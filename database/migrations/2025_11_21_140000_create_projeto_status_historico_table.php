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
            DB::statement("
                CREATE TABLE IF NOT EXISTS projeto_status_historico (
                    id BIGSERIAL PRIMARY KEY,
                    projeto_id BIGINT NOT NULL,
                    status_anterior VARCHAR(50) NULL,
                    status_novo VARCHAR(50) NOT NULL,
                    data_fim_real_anterior DATE NULL,
                    data_fim_real_nova DATE NULL,
                    observacoes TEXT NULL,
                    usuario_id BIGINT NOT NULL,
                    created_at TIMESTAMP NULL,
                    updated_at TIMESTAMP NULL,
                    CONSTRAINT fk_projeto_status_historico_projeto FOREIGN KEY (projeto_id) REFERENCES projetos(id) ON DELETE CASCADE,
                    CONSTRAINT fk_projeto_status_historico_usuario FOREIGN KEY (usuario_id) REFERENCES users(id) ON DELETE CASCADE
                )
            ");

            DB::statement("CREATE INDEX IF NOT EXISTS idx_projeto_status_historico_projeto_id ON projeto_status_historico(projeto_id)");
            DB::statement("CREATE INDEX IF NOT EXISTS idx_projeto_status_historico_usuario_id ON projeto_status_historico(usuario_id)");
            DB::statement("CREATE INDEX IF NOT EXISTS idx_projeto_status_historico_created_at ON projeto_status_historico(created_at)");
        } else {
            Schema::create('projeto_status_historico', function (Blueprint $table) {
                $table->id();
                $table->foreignId('projeto_id')->constrained('projetos')->onDelete('cascade');
                $table->string('status_anterior', 50)->nullable();
                $table->string('status_novo', 50);
                $table->date('data_fim_real_anterior')->nullable();
                $table->date('data_fim_real_nova')->nullable();
                $table->text('observacoes')->nullable();
                $table->foreignId('usuario_id')->constrained('users')->onDelete('cascade');
                $table->timestamps();

                $table->index('projeto_id');
                $table->index('usuario_id');
                $table->index('created_at');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("DROP TABLE IF EXISTS projeto_status_historico CASCADE");
        } else {
            Schema::dropIfExists('projeto_status_historico');
        }
    }
};

