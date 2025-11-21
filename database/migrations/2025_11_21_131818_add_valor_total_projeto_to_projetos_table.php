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
        if (DB::getDriverName() === 'pgsql') {
            // Verificar se a coluna já existe
            $result = DB::select("
                SELECT column_name
                FROM information_schema.columns
                WHERE table_name = 'projetos'
                AND column_name = 'valor_total_projeto'
            ");

            if (empty($result)) {
                DB::statement("
                    ALTER TABLE projetos
                    ADD COLUMN valor_total_projeto DECIMAL(15, 2) NULL
                ");
            }
        } else {
            Schema::table('projetos', function (Blueprint $table) {
                if (!Schema::hasColumn('projetos', 'valor_total_projeto')) {
                    $table->decimal('valor_total_projeto', 15, 2)->nullable();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE projetos DROP COLUMN IF EXISTS valor_total_projeto");
        } else {
            Schema::table('projetos', function (Blueprint $table) {
                if (Schema::hasColumn('projetos', 'valor_total_projeto')) {
                    $table->dropColumn('valor_total_projeto');
                }
            });
        }
    }
};
