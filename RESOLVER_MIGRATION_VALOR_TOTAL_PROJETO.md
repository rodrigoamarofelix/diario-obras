# 🔧 Resolver Migration valor_total_projeto

## ⚠️ Problema Identificado

O Laravel está apresentando um erro ao tentar executar migrations:
```
explode(): Argument #2 ($string) must be of type string, array given
In PostgresBuilder.php line 281
```

Este é um bug conhecido do Laravel com PostgreSQL que ocorre quando o Laravel tenta verificar o status das migrations antes de executá-las.

## ✅ Soluções

### Opção 1: Executar SQL Manualmente (Recomendado)

Execute o SQL diretamente no seu banco PostgreSQL:

```sql
-- Verificar se a coluna já existe
SELECT column_name
FROM information_schema.columns
WHERE table_name = 'projetos'
AND column_name = 'valor_total_projeto';

-- Se não existir, adicionar a coluna
ALTER TABLE projetos
ADD COLUMN IF NOT EXISTS valor_total_projeto DECIMAL(15, 2) NULL;

-- Marcar migration como executada (opcional)
INSERT INTO migrations (migration, batch)
VALUES ('2025_11_21_131818_add_valor_total_projeto_to_projetos_table',
        (SELECT COALESCE(MAX(batch), 0) + 1 FROM migrations))
ON CONFLICT (migration) DO NOTHING;
```

### Opção 2: Usar o Script SQL Fornecido

Execute o arquivo SQL que foi criado:

```bash
# Se tiver acesso ao psql
psql -U seu_usuario -d diario_obras -f database/sql/add_valor_total_projeto.sql
```

Ou copie e cole o conteúdo do arquivo `database/sql/add_valor_total_projeto.sql` no seu cliente PostgreSQL.

### Opção 3: Instalar Driver PostgreSQL e Corrigir Bug do Laravel

1. Instalar extensão PostgreSQL do PHP:
```bash
# Ubuntu/Debian
sudo apt-get install php-pgsql

# Ou via PECL
pecl install pdo_pgsql
```

2. Reiniciar servidor PHP se necessário

3. Verificar se está instalado:
```bash
php -m | grep pgsql
```

4. Tentar executar a migration novamente:
```bash
php artisan migrate
```

## 📋 Verificação

Após executar o SQL, verifique se a coluna foi criada:

```sql
SELECT column_name, data_type, is_nullable
FROM information_schema.columns
WHERE table_name = 'projetos'
AND column_name = 'valor_total_projeto';
```

Você deve ver:
- column_name: valor_total_projeto
- data_type: numeric
- is_nullable: YES

## ✅ Status

Após adicionar a coluna, o sistema estará pronto para usar os novos campos:
- **Valor do Contrato** (readonly) - mostra o valor total do contrato
- **Valor Total do Projeto** (editável) - valor do projeto
- **Valor Restante do Contrato** (readonly) - calculado automaticamente

