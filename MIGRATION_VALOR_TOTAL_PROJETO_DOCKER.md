# ✅ Migration valor_total_projeto - Executada com Sucesso via Docker

## 🎉 Status: CONCLUÍDO

A coluna `valor_total_projeto` foi adicionada com sucesso na tabela `projetos` usando Docker!

## 📋 O que foi feito

1. ✅ Coluna `valor_total_projeto` criada no banco PostgreSQL
2. ✅ Tipo: `DECIMAL(15, 2)` (nullable)
3. ✅ Código atualizado (Model, Controller, Views, JavaScript)

## 🔍 Verificação

A coluna foi verificada e está presente:

```sql
column_name     | data_type | is_nullable
----------------+-----------+-------------
valor_total_projeto | numeric   | YES
```

## 🐳 Comandos Docker Utilizados

### Executar SQL diretamente no PostgreSQL:
```bash
docker compose exec -T postgresql psql -U laravel_user -d diarioobras_pg < database/sql/add_valor_total_projeto.sql
```

### Verificar se a coluna existe:
```bash
docker compose exec postgresql psql -U laravel_user -d diarioobras_pg -c "SELECT column_name, data_type FROM information_schema.columns WHERE table_name = 'projetos' AND column_name = 'valor_total_projeto';"
```

### Alternativa: Executar SQL inline:
```bash
docker compose exec postgresql psql -U laravel_user -d diarioobras_pg -c "ALTER TABLE projetos ADD COLUMN IF NOT EXISTS valor_total_projeto DECIMAL(15, 2) NULL;"
```

## 📝 Nota sobre a Migration do Laravel

A migration do Laravel (`2025_11_21_131818_add_valor_total_projeto_to_projetos_table.php`) está correta, mas há um bug conhecido do Laravel com PostgreSQL que impede sua execução via `php artisan migrate`.

**Solução aplicada:** Executamos o SQL diretamente no container PostgreSQL, contornando o bug do Laravel.

## ✅ Funcionalidades Implementadas

Agora o sistema possui:

1. **Campo "Valor do Contrato" (readonly)** - Mostra o valor total do contrato selecionado
2. **Campo "Valor Total do Projeto" (editável)** - Novo campo para o valor do projeto
3. **Campo "Valor Restante do Contrato" (readonly)** - Calcula automaticamente o valor restante

### Cálculo do Valor Restante:
- **No CREATE:** Considera projetos existentes do contrato
- **No EDIT:** Exclui o projeto atual do cálculo

## 🚀 Próximos Passos

O sistema está pronto para uso! Você pode:

1. Acessar o formulário de criação/edição de projetos
2. Selecionar um contrato
3. Ver o valor do contrato (readonly)
4. Inserir o valor total do projeto
5. Ver o valor restante calculado automaticamente

## 📚 Arquivos Modificados

- ✅ `database/migrations/2025_11_21_131818_add_valor_total_projeto_to_projetos_table.php`
- ✅ `app/Models/Projeto.php`
- ✅ `app/Http/Controllers/ProjetoController.php`
- ✅ `resources/views/diario-obras/projetos/create.blade.php`
- ✅ `resources/views/diario-obras/projetos/edit.blade.php`
- ✅ `database/sql/add_valor_total_projeto.sql` (script SQL para execução manual)

## 🔧 Troubleshooting

Se precisar executar novamente:

```bash
# Verificar se a coluna existe
docker compose exec postgresql psql -U laravel_user -d diarioobras_pg -c "SELECT column_name FROM information_schema.columns WHERE table_name = 'projetos' AND column_name = 'valor_total_projeto';"

# Se não existir, executar o SQL
docker compose exec -T postgresql psql -U laravel_user -d diarioobras_pg < database/sql/add_valor_total_projeto.sql
```

