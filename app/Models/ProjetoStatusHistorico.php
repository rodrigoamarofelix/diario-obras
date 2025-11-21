<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjetoStatusHistorico extends Model
{
    protected $table = 'projeto_status_historico';

    protected $fillable = [
        'projeto_id',
        'status_anterior',
        'status_novo',
        'data_fim_real_anterior',
        'data_fim_real_nova',
        'observacoes',
        'usuario_id',
    ];

    protected $casts = [
        'data_fim_real_anterior' => 'date',
        'data_fim_real_nova' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relacionamento com Projeto
     */
    public function projeto(): BelongsTo
    {
        return $this->belongsTo(Projeto::class);
    }

    /**
     * Relacionamento com Usuario
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accessor para status anterior formatado
     */
    public function getStatusAnteriorFormatadoAttribute(): string
    {
        return $this->formatarStatus($this->status_anterior);
    }

    /**
     * Accessor para status novo formatado
     */
    public function getStatusNovoFormatadoAttribute(): string
    {
        return $this->formatarStatus($this->status_novo);
    }

    /**
     * Formatar status para exibição
     */
    protected function formatarStatus(?string $status): string
    {
        if (!$status) {
            return 'N/A';
        }

        $statusFormatados = [
            'planejamento' => 'Planejamento',
            'em_andamento' => 'Em Andamento',
            'pausado' => 'Pausado',
            'concluido' => 'Concluído',
            'cancelado' => 'Cancelado',
        ];

        return $statusFormatados[$status] ?? ucfirst(str_replace('_', ' ', $status));
    }
}

