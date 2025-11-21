<?php
/**
 * Script para adicionar a coluna valor_total_projeto manualmente
 * Execute: php add_valor_total_projeto_manual.php
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    echo "🔍 Verificando se a coluna valor_total_projeto já existe...\n";

    // Verificar se a coluna existe
    $columnExists = DB::selectOne("
        SELECT column_name
        FROM information_schema.columns
        WHERE table_name = 'projetos'
        AND column_name = 'valor_total_projeto'
    ");

    if ($columnExists) {
        echo "✅ A coluna valor_total_projeto já existe na tabela projetos.\n";
        exit(0);
    }

    echo "📝 Adicionando coluna valor_total_projeto...\n";

    // Adicionar coluna
    DB::statement('ALTER TABLE projetos ADD COLUMN valor_total_projeto DECIMAL(15, 2) NULL');

    echo "✅ Coluna valor_total_projeto adicionada com sucesso!\n";

} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage() . "\n";
    echo "📋 Stack trace:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}

