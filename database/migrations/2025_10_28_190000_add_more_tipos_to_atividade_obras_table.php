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
        Schema::table('atividade_obras', function (Blueprint $table) {
            // Não podemos modificar enum diretamente no PostgreSQL
            // Vamos fazer via SQL raw
        });
        
        // Adicionar novos valores ao enum via SQL direto
        DB::statement("ALTER TYPE atividade_obras_tipo RENAME TO atividade_obras_tipo_old");
        DB::statement("CREATE TYPE atividade_obras_tipo AS ENUM ('construcao', 'demolicao', 'reforma', 'manutencao', 'limpeza', 'seguranca', 'pintura', 'hidraulica', 'eletrica', 'acabamento', 'outros')");
        DB::statement("ALTER TABLE atividade_obras ALTER COLUMN tipo TYPE atividade_obras_tipo USING tipo::text::atividade_obras_tipo");
        DB::statement("DROP TYPE atividade_obras_tipo_old");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('atividade_obras', function (Blueprint $table) {
            //
        });
        
        DB::statement("ALTER TYPE atividade_obras_tipo RENAME TO atividade_obras_tipo_new");
        DB::statement("CREATE TYPE atividade_obras_tipo AS ENUM ('construcao', 'demolicao', 'reforma', 'manutencao', 'limpeza', 'outros')");
        DB::statement("ALTER TABLE atividade_obras ALTER COLUMN tipo TYPE atividade_obras_tipo USING tipo::text::atividade_obras_tipo");
        DB::statement("DROP TYPE atividade_obras_tipo_new");
    }
};

