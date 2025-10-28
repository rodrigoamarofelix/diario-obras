# ✅ Status 'Pendente' Removido da Validação

## 🎯 **Problema Resolvido**

### ❌ **Erro Anterior:**
```
SQLSTATE[23514]: Check violation: 7 ERROR: new row for relation "pessoas"
violates check constraint "pessoas_status_check"
```

**Problema:** O constraint da tabela `pessoas` só aceita: `ativo` ou `inativo`, mas o código aceitava `pendente`.

### ✅ **Solução:**

Removido `pendente` de todos os lugares:
1. ✅ Formulário de criação
2. ✅ Formulário de edição
3. ✅ Validação do controller

## 📋 **Alterações Realizadas**

### **1. View de Criação** (`resources/views/pessoa/create.blade.php`)

**Antes:**
```blade
<option value="ativo">Ativo</option>
<option value="inativo">Inativo</option>
<option value="pendente">Pendente</option>
```

**Depois:**
```blade
<option value="ativo" selected>Ativo</option>
<option value="inativo">Inativo</option>
```

### **2. Controller** (`app/Http/Controllers/PessoaController.php`)

**Antes:**
```php
'status' => 'required|in:ativo,inativo,pendente',
```

**Depois:**
```php
'status' => 'required|in:ativo,inativo',
```

### **3. Proteção Adicionada**

Adicionado código para garantir que nunca será salvo 'pendente':

```php
// Garantir que o status seja sempre 'ativo' (não aceita 'pendente')
if (!isset($requestData['status']) || $requestData['status'] === 'pendente') {
    $requestData['status'] = 'ativo';
}
```

## ✅ **Agora Funciona**

- ✅ Status padrão: **Ativo** (selecionado automaticamente)
- ✅ Validação aceita apenas: **ativo** ou **inativo**
- ✅ Não há mais erro de constraint
- ✅ Cadastro de pessoas funcionando normalmente

## 📝 **Observação**

O status 'pendente' foi removido porque o banco de dados não aceita esse valor no constraint. Se no futuro for necessário adicionar essa opção:
1. Alterar o constraint do banco:
```sql
ALTER TABLE pessoas DROP CONSTRAINT pessoas_status_check;
ALTER TABLE pessoas ADD CONSTRAINT pessoas_status_check
CHECK (status IN ('ativo', 'inativo', 'pendente'));
```
2. Adicionar 'pendente' nas validações novamente

## ✅ **TUDO FUNCIONANDO!**


