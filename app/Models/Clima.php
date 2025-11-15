<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Clima extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'dados_climaticos';

    protected $fillable = [
        'data',
        'cidade',
        'estado',
        'pais',
        'temperatura_max',
        'temperatura_min',
        'temperatura_media',
        'umidade',
        'precipitacao',
        'velocidade_vento',
        'direcao_vento',
        'pressao_atmosferica',
        'indice_uv',
        'condicao',
        'descricao',
        'icone',
        'fonte_api',
        'dados_completos',
        'projeto_id',
    ];

    protected $casts = [
        'data' => 'date',
        'temperatura_max' => 'decimal:2',
        'temperatura_min' => 'decimal:2',
        'temperatura_media' => 'decimal:2',
        'umidade' => 'decimal:2',
        'precipitacao' => 'decimal:2',
        'velocidade_vento' => 'decimal:2',
        'pressao_atmosferica' => 'decimal:2',
        'indice_uv' => 'decimal:2',
        'dados_completos' => 'array',
    ];

    // Relacionamentos
    public function projeto(): BelongsTo
    {
        return $this->belongsTo(Projeto::class);
    }

    // Scopes
    public function scopePorCidade($query, $cidade, $estado)
    {
        return $query->where('cidade', $cidade)
                    ->where('estado', $estado);
    }

    public function scopePorProjeto($query, $projetoId)
    {
        return $query->where('projeto_id', $projetoId);
    }

    public function scopePorPeriodo($query, $dataInicio, $dataFim)
    {
        return $query->whereBetween('data', [$dataInicio, $dataFim]);
    }

    public function scopeComChuva($query)
    {
        return $query->where('precipitacao', '>', 0)
                    ->orWhere('condicao', 'like', '%chuva%')
                    ->orWhere('condicao', 'like', '%rain%');
    }

    public function scopeTemperaturaAlta($query, $temperatura = 30)
    {
        return $query->where('temperatura_max', '>=', $temperatura);
    }

    // Accessors
    public function getTemChuvaAttribute(): bool
    {
        return ($this->precipitacao > 0) ||
               (stripos($this->condicao ?? '', 'chuva') !== false) ||
               (stripos($this->condicao ?? '', 'rain') !== false);
    }

    public function getCondicaoIconeAttribute(): string
    {
        if ($this->tem_chuva) {
            return '🌧️';
        }

        $condicao = strtolower($this->condicao ?? '');

        if (stripos($condicao, 'sol') !== false || stripos($condicao, 'clear') !== false) {
            return '☀️';
        }
        if (stripos($condicao, 'nublado') !== false || stripos($condicao, 'cloud') !== false) {
            return '☁️';
        }
        if (stripos($condicao, 'neblina') !== false || stripos($condicao, 'fog') !== false) {
            return '🌫️';
        }

        return '🌤️';
    }

    public function getCondicaoParaAtividadeAttribute(): string
    {
        if ($this->tem_chuva) {
            return 'ruim';
        }

        if ($this->precipitacao > 5) {
            return 'ruim';
        }

        if ($this->temperatura_max > 35 || $this->temperatura_min < 5) {
            return 'moderada';
        }

        return 'boa';
    }

    public function getRecomendacaoAtividadeAttribute(): string
    {
        if ($this->tem_chuva) {
            return 'Evitar atividades externas. Focar em trabalhos internos ou proteção de materiais.';
        }

        if ($this->temperatura_max > 35) {
            return 'Temperatura muito alta. Aumentar pausas, hidratação e proteção solar.';
        }

        if ($this->temperatura_min < 5) {
            return 'Temperatura muito baixa. Proteger materiais sensíveis ao frio.';
        }

        if ($this->velocidade_vento > 50) {
            return 'Vento forte. Cuidado com materiais leves e estruturas temporárias.';
        }

        return 'Condições climáticas favoráveis para atividades externas.';
    }
}
