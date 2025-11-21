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
        // Adicionar coluna contrato_id usando DB::statement para PostgreSQL
        $columnExists = DB::selectOne("
            SELECT column_name
            FROM information_schema.columns
            WHERE table_name = 'projetos'
            AND column_name = 'contrato_id'
        ");

        if (!$columnExists) {
            // Adicionar coluna
            DB::statement('ALTER TABLE projetos ADD COLUMN contrato_id BIGINT NULL');

            // Adicionar foreign key
            DB::statement('
                ALTER TABLE projetos
                ADD CONSTRAINT projetos_contrato_id_foreign
                FOREIGN KEY (contrato_id) REFERENCES contratos(id)
                ON DELETE SET NULL
            ');
        }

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
        $columnExists = DB::selectOne("
            SELECT column_name
            FROM information_schema.columns
            WHERE table_name = 'projetos'
            AND column_name = 'contrato_id'
        ");

        if ($columnExists) {
            // Remover foreign key
            DB::statement('ALTER TABLE projetos DROP CONSTRAINT IF EXISTS projetos_contrato_id_foreign');
            // Remover coluna
            DB::statement('ALTER TABLE projetos DROP COLUMN contrato_id');
        }
    }
};
