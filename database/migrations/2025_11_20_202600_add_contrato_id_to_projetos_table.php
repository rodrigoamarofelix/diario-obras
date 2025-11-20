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
        // Adicionar coluna contrato_id
        Schema::table('projetos', function (Blueprint $table) {
            if (!Schema::hasColumn('projetos', 'contrato_id')) {
                $table->foreignId('contrato_id')->nullable()->after('contrato')->constrained('contratos')->onDelete('set null');
            }
        });

        // Migrar dados existentes: buscar contrato pelo número e preencher contrato_id
        try {
            $projetos = DB::table('projetos')
                ->whereNotNull('contrato')
                ->where('contrato', '!=', '')
                ->get();

            foreach ($projetos as $projeto) {
                $contrato = DB::table('contratos')
                    ->where('numero', $projeto->contrato)
                    ->first();

                if ($contrato) {
                    DB::table('projetos')
                        ->where('id', $projeto->id)
                        ->update(['contrato_id' => $contrato->id]);
                }
            }
        } catch (\Exception $e) {
            // Ignorar erros na migração de dados
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projetos', function (Blueprint $table) {
            if (Schema::hasColumn('projetos', 'contrato_id')) {
                $table->dropForeign(['contrato_id']);
                $table->dropColumn('contrato_id');
            }
        });
    }
};
