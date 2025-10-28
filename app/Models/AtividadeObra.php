<?php

namespace App\Models;

use App\Models\Pessoa;
use App\Models\MaterialObra;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AtividadeObra extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'projeto_id',
        'data_atividade',
        'titulo',
        'descricao',
        'tipo',
        'status',
        'hora_inicio',
        'hora_fim',
        'tempo_gasto_minutos',
        'observacoes',
        'problemas_encontrados',
        'solucoes_aplicadas',
        'responsavel_id',
        'created_by'
    ];

    protected $casts = [
        'data_atividade' => 'date',
        'hora_inicio' => 'datetime:H:i',
        'hora_fim' => 'datetime:H:i',
    ];

    // Relacionamentos
    public function projeto(): BelongsTo
    {
        return $this->belongsTo(Projeto::class);
    }

    public function responsavel(): BelongsTo
    {
        return $this->belongsTo(Pessoa::class, 'responsavel_id');
    }

    public function criadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function equipe(): HasMany
    {
        return $this->hasMany(EquipeObra::class, 'atividade_id');
    }

    public function materiais(): HasMany
    {
        return $this->hasMany(MaterialObra::class, 'atividade_id');
    }

    public function fotos(): HasMany
    {
        return $this->hasMany(FotoObra::class, 'atividade_id');
    }

    // Scopes
    public function scopeHoje($query)
    {
        return $query->whereDate('data_atividade', today());
    }

    public function scopeEstaSemana($query)
    {
        return $query->whereBetween('data_atividade', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopeConcluidas($query)
    {
        return $query->where('status', 'concluido');
    }

    public function scopeEmAndamento($query)
    {
        return $query->where('status', 'em_andamento');
    }

    // Método para processar consumo de materiais ao concluir atividade
    public function processarConsumoMateriais()
    {
        if ($this->status !== 'concluido') {
            return false;
        }

        $materiaisVinculados = $this->materiais()
            ->where('tipo_movimento', 'entrada')
            ->withTrashed()
            ->get();

        $materiaisConsumidos = [];

        foreach ($materiaisVinculados as $material) {
            try {
                // Buscar o material no estoque (sem filtro de atividade)
                $materialEstoque = MaterialObra::where('nome_material', $material->nome_material)
                    ->where('projeto_id', $this->projeto_id)
                    ->whereNull('atividade_id') // Material em estoque
                    ->where('tipo_movimento', 'entrada')
                    ->where('estoque_atual', '>', 0)
                    ->first();

                if ($materialEstoque) {
                    // Dar baixa no estoque
                    $materialEstoque->darBaixaEstoque($material->quantidade);
                    $materiaisConsumidos[] = [
                        'material' => $material->nome_material,
                        'quantidade' => $material->quantidade,
                        'sucesso' => true
                    ];
                }
            } catch (\Exception $e) {
                $materiaisConsumidos[] = [
                    'material' => $material->nome_material,
                    'quantidade' => $material->quantidade,
                    'sucesso' => false,
                    'erro' => $e->getMessage()
                ];
            }
        }

        return $materiaisConsumidos;
    }

    // Verificar se pode consumir materiais
    public function podeConsumirMateriais()
    {
        $materiaisVinculados = $this->materiais()
            ->where('tipo_movimento', 'entrada')
            ->get();

        foreach ($materiaisVinculados as $material) {
            $materialEstoque = MaterialObra::where('nome_material', $material->nome_material)
                ->where('projeto_id', $this->projeto_id)
                ->whereNull('atividade_id')
                ->where('tipo_movimento', 'entrada')
                ->first();

            if (!$materialEstoque || $materialEstoque->estoque_atual < $material->quantidade) {
                return false;
            }
        }

        return true;
    }
}
