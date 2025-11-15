<?php

namespace App\Services;

use App\Models\MaterialObra;
use App\Models\Notificacao;
use Illuminate\Support\Facades\Auth;

class AlertaEstoqueService
{
    /**
     * Verificar estoques baixos e criar alertas
     */
    public function verificarEstoqueBaixo()
    {
        $materiaisBaixoEstoque = MaterialObra::comBaixoEstoque()
            ->with(['projeto', 'responsavel'])
            ->get();

        $alertas = [];

        foreach ($materiaisBaixoEstoque as $material) {
            $status = $material->status_estoque;

            if ($status === 'critico') {
                $this->criarNotificacaoUrgente($material);
            } elseif ($status === 'baixo') {
                $this->criarNotificacaoBaixoEstoque($material);
            }

            $alertas[] = $material;
        }

        return $alertas;
    }

    /**
     * Verificar materiais que precisam ser repostos
     */
    public function verificarMateriaisParaReposicao()
    {
        return MaterialObra::where('alertar_baixo_estoque', true)
            ->get()
            ->filter(function ($material) {
                return $material->verificarNecessidadeReposicao();
            });
    }

    /**
     * Obter estatísticas de estoque por projeto
     */
    public function getEstatisticasEstoquePorProjeto($projetoId = null)
    {
        $query = MaterialObra::query();

        if ($projetoId) {
            $query->where('projeto_id', $projetoId);
        }

        $materiais = $query->where('alertar_baixo_estoque', true)->get();

        $stats = [
            'total_materiais' => $materiais->count(),
            'estoque_critico' => $materiais->filter(fn($m) => $m->status_estoque === 'critico')->count(),
            'estoque_baixo' => $materiais->filter(fn($m) => $m->status_estoque === 'baixo')->count(),
            'estoque_ok' => $materiais->filter(fn($m) => $m->status_estoque === 'ok')->count(),
            'valor_total_estoque' => $materiais->sum(function($m) {
                return $m->estoque_atual * ($m->valor_unitario ?? 0);
            }),
            'materiais_para_reposicao' => $materiais->filter(fn($m) => $m->verificarNecessidadeReposicao())->count(),
        ];

        return $stats;
    }

    /**
     * Listar materiais com alerta
     */
    public function listarMateriaisComAlerta($projetoId = null)
    {
        $query = MaterialObra::where('alertar_baixo_estoque', true)
            ->with(['projeto', 'responsavel']);

        if ($projetoId) {
            $query->where('projeto_id', $projetoId);
        }

        return $query->get()->filter(function ($material) {
            return $material->precisaAlerta();
        })->sortByDesc(function ($material) {
            // Priorizar estoque crítico
            return $material->status_estoque === 'critico' ? 2 : ($material->status_estoque === 'baixo' ? 1 : 0);
        })->values();
    }

    /**
     * Criar notificação de estoque crítico
     */
    private function criarNotificacaoUrgente(MaterialObra $material)
    {
        Notificacao::updateOrCreate(
            [
                'tipo' => 'estoque_critico',
                'modelo' => get_class($material),
                'modelo_id' => $material->id,
                'lida' => false,
            ],
            [
                'user_id' => $material->responsavel_id ?? Auth::id(),
                'titulo' => 'Estoque Crítico!',
                'mensagem' => "Material '{$material->nome_material}' em estoque crítico no projeto {$material->projeto->nome}",
                'cor' => 'danger',
                'icone' => 'fas fa-exclamation-triangle',
            ]
        );
    }

    /**
     * Criar notificação de estoque baixo
     */
    private function criarNotificacaoBaixoEstoque(MaterialObra $material)
    {
        Notificacao::updateOrCreate(
            [
                'tipo' => 'estoque_baixo',
                'modelo' => get_class($material),
                'modelo_id' => $material->id,
                'lida' => false,
            ],
            [
                'user_id' => $material->responsavel_id ?? Auth::id(),
                'titulo' => 'Estoque Baixo',
                'mensagem' => "Material '{$material->nome_material}' com estoque baixo no projeto {$material->projeto->nome}",
                'cor' => 'warning',
                'icone' => 'fas fa-exclamation-circle',
            ]
        );
    }

    /**
     * Obter resumo de alertas para dashboard
     */
    public function getResumoAlertas()
    {
        $alertas = [
            'critico' => MaterialObra::estoqueCritico()->count(),
            'baixo' => MaterialObra::comBaixoEstoque()->count(),
            'para_reposicao' => $this->verificarMateriaisParaReposicao()->count(),
        ];

        return $alertas;
    }
}

