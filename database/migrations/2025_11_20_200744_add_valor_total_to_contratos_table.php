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
                WHERE table_name = 'contratos'
                AND column_name = 'valor_total'
            ");

            if (empty($result)) {
                DB::statement("
                    ALTER TABLE contratos
                    ADD COLUMN valor_total DECIMAL(15, 2) NULL
                ");
            }
        } else {
            Schema::table('contratos', function (Blueprint $table) {
                if (!Schema::hasColumn('contratos', 'valor_total')) {
                    $table->decimal('valor_total', 15, 2)->nullable()->after('descricao');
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
            DB::statement("ALTER TABLE contratos DROP COLUMN IF EXISTS valor_total");
        } else {
            Schema::table('contratos', function (Blueprint $table) {
                $table->dropColumn('valor_total');
            });
        }
    }
};
