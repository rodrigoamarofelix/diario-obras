<?php

namespace App\Http\Controllers;

use App\Models\Clima;
use App\Models\Projeto;
use App\Services\ClimaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ClimaController extends Controller
{
    protected ClimaService $climaService;

    public function __construct(ClimaService $climaService)
    {
        $this->climaService = $climaService;
    }

    /**
     * Exibir previsão do tempo para um projeto
     */
    public function index(Request $request)
    {
        $projetoId = $request->get('projeto_id');
        $dias = $request->get('dias', 7);

        $projetos = Projeto::ativos()->get();
        $projetoSelecionado = $projetoId ? Projeto::find($projetoId) : null;

        $previsoes = collect([]);
        $alertas = [];
        $localizacaoAtual = null;

        // Se não houver projeto selecionado, não buscar previsão aqui
        // A busca será feita via JavaScript usando GPS do usuário
        if ($projetoSelecionado) {
            try {
                // Buscar previsão
                $previsoes = $this->climaService->buscarPrevisao(
                    $projetoSelecionado->cidade,
                    $projetoSelecionado->estado,
                    'BR',
                    $dias,
                    $projetoSelecionado->id
                );

                $localizacaoAtual = "{$projetoSelecionado->cidade}/{$projetoSelecionado->estado}";

                // Verificar alertas climáticos (chuva, calor, frio, vento, umidade)
                $alertas = $this->climaService->verificarAlertasClimaticos($projetoSelecionado->id);
            } catch (\Exception $e) {
                // Não redirecionar, apenas mostrar erro na view
                $error = 'Erro ao buscar previsão do tempo: ' . $e->getMessage();
                return view('diario-obras.clima.index', compact('projetos', 'projetoSelecionado', 'previsoes', 'alertas', 'dias', 'error', 'localizacaoAtual'));
            }
        }

        return view('diario-obras.clima.index', compact('projetos', 'projetoSelecionado', 'previsoes', 'alertas', 'dias', 'localizacaoAtual'));
    }

    /**
     * Buscar previsão via AJAX
     */
    public function buscarPrevisao(Request $request)
    {
        $request->validate([
            'projeto_id' => 'nullable|exists:projetos,id',
            'dias' => 'nullable|integer|min:1|max:15',
            'lat' => 'nullable|numeric',
            'lon' => 'nullable|numeric',
        ]);

        $dias = $request->get('dias', 7);
        $previsoes = collect([]);
        $localizacao = null;

        try {
            // Se tiver projeto_id, usar localização do projeto
            if ($request->projeto_id) {
                $projeto = Projeto::findOrFail($request->projeto_id);
                $previsoes = $this->climaService->buscarPrevisao(
                    $projeto->cidade,
                    $projeto->estado,
                    'BR',
                    $dias,
                    $projeto->id
                );
                $localizacao = "{$projeto->cidade}/{$projeto->estado}";
            }
            // Se tiver coordenadas GPS, usar localização do usuário
            elseif ($request->lat && $request->lon) {
                // Buscar nome da cidade pelas coordenadas
                $localizacaoInfo = $this->climaService->buscarCidadePorCoordenadas(
                    $request->lat,
                    $request->lon
                );

                $previsoes = $this->climaService->buscarPrevisaoPorCoordenadas(
                    $request->lat,
                    $request->lon,
                    $dias,
                    null
                );

                // Formatar localização: "Cidade/UF" ou "Cidade" ou "GPS"
                if (!empty($localizacaoInfo['cidade']) && $localizacaoInfo['cidade'] !== 'Localização GPS') {
                    if (!empty($localizacaoInfo['estado'])) {
                        $localizacao = "{$localizacaoInfo['cidade']}/{$localizacaoInfo['estado']}";
                    } else {
                        $localizacao = $localizacaoInfo['cidade'];
                    }
                } else {
                    $localizacao = "GPS ({$request->lat}, {$request->lon})";
                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Informe um projeto ou coordenadas GPS',
                ], 400);
            }

            return response()->json([
                'success' => true,
                'localizacao' => $localizacao,
                'previsoes' => $previsoes->map(function ($clima) {
                    return [
                        'id' => $clima->id,
                        'data' => $clima->data->format('d/m/Y'),
                        'dia_semana' => $clima->data->format('l'),
                        'temperatura_max' => $clima->temperatura_max,
                        'temperatura_min' => $clima->temperatura_min,
                        'temperatura_media' => $clima->temperatura_media,
                        'umidade' => $clima->umidade,
                        'precipitacao' => $clima->precipitacao,
                        'condicao' => $clima->condicao,
                        'icone' => $clima->condicao_icone,
                        'tem_chuva' => $clima->tem_chuva,
                        'condicao_para_atividade' => $clima->condicao_para_atividade,
                        'recomendacao' => $clima->recomendacao_atividade,
                    ];
                }),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar previsão: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Exibir análise de impacto do clima na produtividade
     */
    public function analiseImpacto(Request $request)
    {
        $request->validate([
            'projeto_id' => 'required|exists:projetos,id',
            'data_inicio' => 'required|date',
            'data_fim' => 'required|date|after_or_equal:data_inicio',
        ]);

        $projeto = Projeto::findOrFail($request->projeto_id);
        $dataInicio = Carbon::parse($request->data_inicio);
        $dataFim = Carbon::parse($request->data_fim);

        try {
            $analise = $this->climaService->analisarImpactoProdutividade(
                $projeto->id,
                $dataInicio,
                $dataFim
            );

            return view('diario-obras.clima.analise', compact('projeto', 'analise', 'dataInicio', 'dataFim'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao analisar impacto: ' . $e->getMessage());
        }
    }

    /**
     * Obter sugestões de atividades baseadas no clima
     */
    public function sugestoesAtividades(Request $request)
    {
        $request->validate([
            'projeto_id' => 'required|exists:projetos,id',
            'data' => 'required|date',
        ]);

        $projeto = Projeto::findOrFail($request->projeto_id);
        $data = Carbon::parse($request->data);

        try {
            $sugestoes = $this->climaService->sugerirAtividades($projeto, $data);

            return response()->json([
                'success' => true,
                'sugestoes' => $sugestoes,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao obter sugestões: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Testar alertas climáticos (gera alertas de exemplo para visualização)
     */
    public function testarAlertas(Request $request)
    {
        try {
            $projetoId = $request->get('projeto_id');

            if (!$projetoId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Selecione um projeto primeiro',
                ], 400);
            }

            // Tentar buscar projeto com timeout
            $projeto = Projeto::find($projetoId);

            if (!$projeto) {
                return response()->json([
                    'success' => false,
                    'message' => 'Projeto não encontrado',
                ], 404);
            }

            // Buscar previsões reais (pode usar cache se disponível)
            $previsoes = $this->climaService->buscarPrevisao(
                $projeto->cidade,
                $projeto->estado,
                'BR',
                3,
                $projeto->id
            );

            // Criar alertas de teste baseados nas previsões reais, mas com limites ajustados
            $alertasTeste = [];

            foreach ($previsoes->take(3) as $index => $previsao) {
                $horasRestantes = now()->diffInHours($previsao->data->startOfDay());

                // Ajustar limites para teste (mais fáceis de atingir)
                $tempMax = $previsao->temperatura_max ?? 0;
                $tempMin = $previsao->temperatura_min ?? 0;
                $vento = $previsao->velocidade_vento ?? 0;
                $umidade = $previsao->umidade ?? 50;
                $precipitacao = $previsao->precipitacao ?? 0;

                // Teste: Calor (se temp > 25°C, considerar como alerta)
                if ($tempMax > 25) {
                    $alertasTeste[] = [
                        'tipo' => 'calor',
                        'projeto' => $projeto->nome,
                        'data' => $previsao->data->format('d/m/Y'),
                        'temperatura' => $tempMax,
                        'horas_restantes' => $horasRestantes,
                        'severidade' => $tempMax > 30 ? 'alta' : 'moderada',
                    ];
                }

                // Teste: Frio (se temp < 20°C, considerar como alerta)
                if ($tempMin < 20 && $tempMin > 0) {
                    $alertasTeste[] = [
                        'tipo' => 'frio',
                        'projeto' => $projeto->nome,
                        'data' => $previsao->data->format('d/m/Y'),
                        'temperatura' => $tempMin,
                        'horas_restantes' => $horasRestantes,
                        'severidade' => $tempMin < 15 ? 'moderada' : 'baixa',
                    ];
                }

                // Teste: Vento (se > 20 km/h, considerar como alerta)
                if ($vento > 20) {
                    $alertasTeste[] = [
                        'tipo' => 'vento',
                        'projeto' => $projeto->nome,
                        'data' => $previsao->data->format('d/m/Y'),
                        'velocidade' => $vento,
                        'horas_restantes' => $horasRestantes,
                        'severidade' => $vento > 30 ? 'alta' : 'moderada',
                    ];
                }

                // Teste: Chuva (se > 1mm, considerar como alerta)
                if ($precipitacao > 1) {
                    $alertasTeste[] = [
                        'tipo' => 'chuva',
                        'projeto' => $projeto->nome,
                        'data' => $previsao->data->format('d/m/Y'),
                        'precipitacao' => $precipitacao,
                        'horas_restantes' => $horasRestantes,
                        'severidade' => $precipitacao > 5 ? 'alta' : 'moderada',
                    ];
                }

                // Teste: Umidade (se < 40% ou > 70%, considerar como alerta)
                if ($umidade < 40 || $umidade > 70) {
                    $alertasTeste[] = [
                        'tipo' => 'umidade',
                        'projeto' => $projeto->nome,
                        'data' => $previsao->data->format('d/m/Y'),
                        'umidade' => $umidade,
                        'horas_restantes' => $horasRestantes,
                        'severidade' => ($umidade < 30 || $umidade > 80) ? 'alta' : 'moderada',
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'alertas' => $alertasTeste,
                'total' => count($alertasTeste),
                'modo_teste' => true,
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            // Erro de conexão com banco
            return response()->json([
                'success' => false,
                'message' => 'Erro de conexão com o banco de dados. Tente novamente em alguns instantes.',
                'error' => 'Database connection timeout',
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao testar alertas: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Verificar alertas de chuva
     */
    public function verificarAlertas(Request $request)
    {
        $projetoId = $request->get('projeto_id');

        try {
            $alertas = $this->climaService->verificarAlertasClimaticos($projetoId);

            return response()->json([
                'success' => true,
                'alertas' => $alertas,
                'total' => count($alertas),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao verificar alertas: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Atualizar previsão do tempo manualmente
     */
    public function atualizarPrevisao(Request $request)
    {
        $projetoId = $request->get('projeto_id');
        $dias = $request->get('dias', 7);

        if (!$projetoId) {
            return redirect()->route('diario-obras.clima.index')
                ->with('error', 'Projeto não informado.');
        }

        $projeto = Projeto::findOrFail($projetoId);

        try {
            $previsoes = $this->climaService->buscarPrevisao(
                $projeto->cidade,
                $projeto->estado,
                'BR',
                $dias,
                $projeto->id
            );

            // Verificar alertas após atualizar
            $this->climaService->verificarAlertasClimaticos($projeto->id);

            return redirect()->route('diario-obras.clima.index', ['projeto_id' => $projeto->id, 'dias' => $dias])
                ->with('success', 'Previsão do tempo atualizada com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao atualizar previsão: ' . $e->getMessage());
        }
    }
}
