<?php
/**
 * Script para adicionar coluna diretamente via PDO
 * Execute: php add_coluna_direct.php
 */

// Carregar variáveis de ambiente
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') === false) continue;
        list($key, $value) = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);
        if (!empty($key)) {
            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }
}

// Obter configuração do banco
$host = $_ENV['DB_HOST'] ?? 'localhost';
$port = $_ENV['DB_PORT'] ?? '5432';
$database = $_ENV['DB_DATABASE'] ?? 'diario_obras';
$username = $_ENV['DB_USERNAME'] ?? 'postgres';
$password = $_ENV['DB_PASSWORD'] ?? '';

try {
    echo "🔌 Conectando ao banco de dados...\n";
    $pdo = new PDO(
        "pgsql:host=$host;port=$port;dbname=$database",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    echo "🔍 Verificando se a coluna valor_total_projeto já existe...\n";

    $stmt = $pdo->query("
        SELECT column_name
        FROM information_schema.columns
        WHERE table_name = 'projetos'
        AND column_name = 'valor_total_projeto'
    ");

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        echo "✅ A coluna valor_total_projeto já existe na tabela projetos.\n";
        exit(0);
    }

    echo "📝 Adicionando coluna valor_total_projeto...\n";

    $pdo->exec("
        ALTER TABLE projetos
        ADD COLUMN valor_total_projeto DECIMAL(15, 2) NULL
    ");

    echo "✅ Coluna valor_total_projeto adicionada com sucesso!\n";

    // Marcar migration como executada na tabela migrations
    echo "📝 Marcando migration como executada...\n";
    $migrationName = '2025_11_21_131818_add_valor_total_projeto_to_projetos_table';

    $stmt = $pdo->prepare("
        INSERT INTO migrations (migration, batch)
        VALUES (?, (SELECT COALESCE(MAX(batch), 0) + 1 FROM migrations))
        ON CONFLICT (migration) DO NOTHING
    ");

    try {
        $stmt->execute([$migrationName]);
        echo "✅ Migration marcada como executada!\n";
    } catch (PDOException $e) {
        // Tabela migrations pode não existir ou já estar marcada
        echo "⚠️  Não foi possível marcar a migration (pode já estar marcada): " . $e->getMessage() . "\n";
    }

} catch (PDOException $e) {
    echo "❌ Erro: " . $e->getMessage() . "\n";
    exit(1);
}

