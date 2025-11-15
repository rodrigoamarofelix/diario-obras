<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Usar DB::statement para contornar bug do Laravel com PostgreSQL
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("
                CREATE TABLE IF NOT EXISTS dados_climaticos (
                    id BIGSERIAL PRIMARY KEY,
                    data DATE NOT NULL,
                    cidade VARCHAR(100) NOT NULL,
                    estado VARCHAR(2) NOT NULL,
                    pais VARCHAR(50) DEFAULT 'Brasil',
                    temperatura_max DECIMAL(5,2) NULL,
                    temperatura_min DECIMAL(5,2) NULL,
                    temperatura_media DECIMAL(5,2) NULL,
                    umidade DECIMAL(5,2) NULL,
                    precipitacao DECIMAL(8,2) NULL,
                    velocidade_vento DECIMAL(6,2) NULL,
                    direcao_vento VARCHAR(10) NULL,
                    pressao_atmosferica DECIMAL(7,2) NULL,
                    indice_uv DECIMAL(4,2) NULL,
                    condicao VARCHAR(50) NULL,
                    descricao TEXT NULL,
                    icone VARCHAR(50) NULL,
                    fonte_api VARCHAR(50) DEFAULT 'openweathermap',
                    dados_completos JSONB NULL,
                    projeto_id BIGINT NULL,
                    created_at TIMESTAMP NULL,
                    updated_at TIMESTAMP NULL,
                    deleted_at TIMESTAMP NULL,
                    CONSTRAINT fk_dados_climaticos_projeto FOREIGN KEY (projeto_id) REFERENCES projetos(id) ON DELETE CASCADE
                )
            ");

            DB::statement("CREATE INDEX IF NOT EXISTS idx_dados_climaticos_projeto_id ON dados_climaticos(projeto_id)");
            DB::statement("CREATE INDEX IF NOT EXISTS idx_dados_climaticos_data ON dados_climaticos(data)");
            DB::statement("CREATE INDEX IF NOT EXISTS idx_dados_climaticos_cidade_estado ON dados_climaticos(cidade, estado)");
            DB::statement("CREATE UNIQUE INDEX IF NOT EXISTS unique_clima_local ON dados_climaticos(data, cidade, estado) WHERE deleted_at IS NULL");
        } else {
            Schema::create('dados_climaticos', function (Blueprint $table) {
            $table->id();
            $table->date('data');
            $table->string('cidade', 100);
            $table->string('estado', 2);
            $table->string('pais', 50)->default('Brasil');

            // Dados climáticos principais
            $table->decimal('temperatura_max', 5, 2)->nullable();
            $table->decimal('temperatura_min', 5, 2)->nullable();
            $table->decimal('temperatura_media', 5, 2)->nullable();
            $table->decimal('umidade', 5, 2)->nullable();
            $table->decimal('precipitacao', 8, 2)->nullable(); // mm
            $table->decimal('velocidade_vento', 6, 2)->nullable(); // km/h
            $table->string('direcao_vento', 10)->nullable();
            $table->decimal('pressao_atmosferica', 7, 2)->nullable(); // hPa
            $table->decimal('indice_uv', 4, 2)->nullable();
            $table->string('condicao', 50)->nullable(); // sol, nublado, chuva, etc
            $table->text('descricao')->nullable();
            $table->string('icone', 50)->nullable(); // código do ícone da API

            // Dados da API
            $table->string('fonte_api', 50)->default('openweathermap'); // openweathermap, climatempo, etc
            $table->json('dados_completos')->nullable(); // JSON com todos os dados da API

            // Relacionamento com projetos (opcional)
            $table->unsignedBigInteger('projeto_id')->nullable();
            $table->foreign('projeto_id')->references('id')->on('projetos')->onDelete('cascade');

            $table->timestamps();
            $table->softDeletes();

            // Índices para busca rápida
            $table->index('projeto_id');
            $table->index('data');
            $table->index('cidade');
            $table->index('estado');

            // Nota: Unique constraint será adicionado via SQL separado devido a bug do Laravel com PostgreSQL
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dados_climaticos');
    }
};
