<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('material_obras', function (Blueprint $table) {
            // Campos de controle de estoque
            $table->decimal('estoque_atual', 10, 3)->default(0)->after('quantidade');
            $table->decimal('estoque_minimo', 10, 3)->default(0)->after('estoque_atual');
            $table->decimal('estoque_maximo', 10, 3)->default(0)->after('estoque_minimo');
            $table->boolean('alertar_baixo_estoque')->default(true)->after('estoque_maximo');

            // Campos para análise
            $table->string('fornecedor_preferido')->nullable()->after('fornecedor');
            $table->decimal('custo_medio', 10, 2)->nullable()->after('valor_total');
            $table->integer('dias_para_reposicao')->nullable()->after('custo_medio');

            // Tracking de movimentação
            $table->string('numero_lote')->nullable()->after('nota_fiscal');
            $table->date('data_validade')->nullable()->after('numero_lote');
            $table->enum('prioridade', ['baixa', 'media', 'alta'])->default('media')->after('dias_para_reposicao');

            $table->index(['alertar_baixo_estoque', 'estoque_atual']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('material_obras', function (Blueprint $table) {
            $table->dropIndex(['alertar_baixo_estoque', 'estoque_atual']);
            $table->dropColumn([
                'estoque_atual',
                'estoque_minimo',
                'estoque_maximo',
                'alertar_baixo_estoque',
                'fornecedor_preferido',
                'custo_medio',
                'dias_para_reposicao',
                'numero_lote',
                'data_validade',
                'prioridade'
            ]);
        });
    }
};

