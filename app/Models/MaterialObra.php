<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class MaterialObra extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'projeto_id',
        'atividade_id',
        'nome_material',
        'tipo',
        'descricao',
        'unidade_medida',
        'quantidade',
        'estoque_atual',
        'estoque_minimo',
        'estoque_maximo',
        'alertar_baixo_estoque',
        'valor_unitario',
        'valor_total',
        'tipo_movimento',
        'data_movimento',
        'fornecedor',
        'fornecedor_preferido',
        'nota_fiscal',
        'numero_lote',
        'data_validade',
        'custo_medio',
        'dias_para_reposicao',
        'prioridade',
        'observacoes',
        'responsavel_id',
        'created_by'
    ];

    protected $casts = [
        'data_movimento' => 'date',
        'data_validade' => 'date',
        'quantidade' => 'decimal:3',
        'valor_unitario' => 'decimal:2',
        'valor_total' => 'decimal:2',
        'estoque_atual' => 'decimal:3',
        'estoque_minimo' => 'decimal:3',
        'estoque_maximo' => 'decimal:3',
        'custo_medio' => 'decimal:2',
        'alertar_baixo_estoque' => 'boolean',
    ];

    // Relacionamentos
    public function projeto(): BelongsTo
    {
        return $this->belongsTo(Projeto::class);
    }

    public function atividade(): BelongsTo
    {
        return $this->belongsTo(AtividadeObra::class, 'atividade_id');
    }

    public function responsavel(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsavel_id');
    }

    public function criadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scopes
    public function scopeComBaixoEstoque($query)
    {
        return $query->whereColumn('estoque_atual', '<=', 'estoque_minimo')
                    ->where('alertar_baixo_estoque', true);
    }

    public function scopeEstoqueCritico($query)
    {
        return $query->where('estoque_atual', '<=', DB::raw('estoque_minimo * 0.5'));
    }

    public function scopePorTipoMovimento($query, $tipo)
    {
        return $query->where('tipo_movimento', $tipo);
    }

    // Accessors
    public function getStatusEstoqueAttribute()
    {
        if (!$this->alertar_baixo_estoque || !$this->estoque_minimo) {
            return 'sem_controle';
        }

        if ($this->estoque_atual <= ($this->estoque_minimo * 0.5)) {
            return 'critico';
        }

        if ($this->estoque_atual <= $this->estoque_minimo) {
            return 'baixo';
        }

        if ($this->estoque_atual >= $this->estoque_maximo) {
            return 'maximo';
        }

        return 'ok';
    }

    public function getPercentualEstoqueAttribute()
    {
        if (!$this->estoque_maximo || $this->estoque_maximo == 0) {
            return 0;
        }

        return round(($this->estoque_atual / $this->estoque_maximo) * 100, 2);
    }

    // Methods
    public function verificarNecessidadeReposicao()
    {
        if (!$this->dias_para_reposicao) {
            return false;
        }

        $consumoDiario = $this->calcularConsumoDiario();
        $estoqueEmDias = $this->estoque_atual / ($consumoDiario ?: 1);

        return $estoqueEmDias <= $this->dias_para_reposicao;
    }

    public function calcularConsumoDiario()
    {
        $movimentos = self::where('nome_material', $this->nome_material)
            ->where('projeto_id', $this->projeto_id)
            ->where('tipo_movimento', 'saida')
            ->where('data_movimento', '>=', now()->subDays(30))
            ->get();

        if ($movimentos->isEmpty()) {
            return 0;
        }

        $totalSaidas = $movimentos->sum('quantidade');
        return $totalSaidas / 30;
    }

    public function precisaAlerta()
    {
        return $this->status_estoque === 'baixo' ||
               $this->status_estoque === 'critico' ||
               $this->verificarNecessidadeReposicao();
    }

    // Mutators
    public function calcularValorTotal()
    {
        $this->valor_total = $this->quantidade * $this->valor_unitario;
    }

    // Método para dar baixa automática no estoque
    public function darBaixaEstoque($quantidade)
    {
        if ($this->estoque_atual < $quantidade) {
            throw new \Exception('Estoque insuficiente! Disponível: ' . $this->estoque_atual);
        }

        $this->estoque_atual -= $quantidade;
        $this->save();

        // Registrar movimento de saída
        MaterialObra::create([
            'projeto_id' => $this->projeto_id,
            'atividade_id' => $this->atividade_id,
            'nome_material' => $this->nome_material,
            'descricao' => 'Consumo automático da atividade',
            'unidade_medida' => $this->unidade_medida,
            'quantidade' => $quantidade,
            'estoque_atual' => $this->estoque_atual,
            'estoque_minimo' => $this->estoque_minimo,
            'estoque_maximo' => $this->estoque_maximo,
            'alertar_baixo_estoque' => $this->alertar_baixo_estoque,
            'valor_unitario' => $this->valor_unitario,
            'valor_total' => $quantidade * ($this->valor_unitario ?? 0),
            'tipo_movimento' => 'saida',
            'data_movimento' => now(),
            'fornecedor' => $this->fornecedor,
            'fornecedor_preferido' => $this->fornecedor_preferido,
            'numero_lote' => $this->numero_lote,
            'data_validade' => $this->data_validade,
            'custo_medio' => $this->custo_medio,
            'dias_para_reposicao' => $this->dias_para_reposicao,
            'prioridade' => $this->prioridade,
            'observacoes' => "Consumo automático - Atividade: {$this->atividade_id}",
            'responsavel_id' => auth()->id(),
            'created_by' => auth()->id(),
        ]);

        return $this;
    }

    // Verificar se há estoque disponível
    public function temEstoqueSuficiente($quantidade)
    {
        return $this->estoque_atual >= $quantidade;
    }
}
