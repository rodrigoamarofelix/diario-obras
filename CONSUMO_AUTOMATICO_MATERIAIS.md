# 🔄 Sistema de Consumo Automático de Materiais

## ✅ FLUXO IMPLEMENTADO:

### 1. **ENTRADA DE MATERIAL** (Cadastro)
```
📦 Material Cadastrado
├─ Nome: Cimento Portland
├─ Quantidade: 100 sacas
├─ Tipo: ENTRADA
├─ Estoque Atual: 100
├─ Estoque Mínimo: 20
└─ Estoque Máximo: 150

✅ Estoque aumenta automaticamente
```

### 2. **ASSOCIAÇÃO COM ATIVIDADE**
```
🏗️ Atividade Criada
├─ Título: Fundação da estrutura
├─ Materiais necessários:
│   ├─ Cimento Portland: 10 sacas
│   └─ Ferro CA-50: 50 barras
└─ Status: Planejado/Em Andamento

✅ Materiais vinculados à atividade
```

### 3. **CONSUMO AUTOMÁTICO** (Ao Concluir Atividade)
```
✅ Atividade mudou status para "CONCLUÍDO"

🔧 Sistema processa automaticamente:
├─ Cimento: 10 sacas usadas
│   ├─ Estoque atual: 100 → 90
│   ├─ Registro de SAÍDA criado
│   └─ Estoque ainda OK (90 > 20)
│
└─ Ferro: 50 barras usadas
    ├─ Estoque atual: 500 → 450
    ├─ Registro de SAÍDA criado
    └─ Estoque ainda OK (450 > 100)

⚠️ Se estoque ficar baixo: ALERTA gerado
```

## 📊 CENÁRIOS:

### ✅ Cenário 1: Sucesso
```
Antes:
- Estoque Cimento: 100 sacas
- Atividade usa: 10 sacas
- Após: 90 sacas (OK)

Resultado: Consumo registrado com sucesso
```

### ⚠️ Cenário 2: Estoque Fica Baixo
```
Antes:
- Estoque Areia: 18 m³
- Atividade usa: 5 m³
- Após: 13 m³ (< mínimo de 15!)

Resultado: 
- Consumo registrado
- ALERTA gerado automaticamente
- Notificação enviada
```

### ❌ Cenário 3: Estoque Insuficiente
```
Antes:
- Estoque Cimento: 5 sacas
- Atividade precisa: 10 sacas

Resultado: 
- Erro: "Estoque insuficiente!"
- Atividade pode ser concluída mas com alerta
- Sistema mostra mensagem de erro
```

## 🔧 IMPLEMENTAÇÃO:

### Métodos Criados:

#### 1. `MaterialObra::darBaixaEstoque($quantidade)`
```php
// Dar baixa no estoque com validação
$material->darBaixaEstoque(10);

// Valida estoque suficiente
// Atualiza estoque_atual
// Cria registro de SAÍDA automático
```

#### 2. `MaterialObra::temEstoqueSuficiente($quantidade)`
```php
// Verificar se tem estoque suficiente
if ($material->temEstoqueSuficiente(10)) {
    // Pode consumir
}
```

#### 3. `AtividadeObra::processarConsumoMateriais()`
```php
// Processa consumo de todos os materiais vinculados
$resultado = $atividade->processarConsumoMateriais();

// Retorna array com resultados:
// [
//     ['material' => 'Cimento', 'quantidade' => 10, 'sucesso' => true],
//     ['material' => 'Ferro', 'quantidade' => 50, 'sucesso' => true]
// ]
```

#### 4. `AtividadeObra::podeConsumirMateriais()`
```php
// Verificar se pode consumir antes de concluir
if ($atividade->podeConsumirMateriais()) {
    // Todos os materiais têm estoque suficiente
}
```

### Controller Atualizado:

**`AtividadeObraController::update()`**

```php
// Quando status muda para 'concluido':
if ($request->status === 'concluido' && $statusAnterior !== 'concluido') {
    // Processa consumo automático
    $consumo = $atividade->processarConsumoMateriais();
    
    // Mensagem de sucesso com quantidade consumida
    $mensagem = 'Atividade concluída! X materiais consumidos.';
}
```

## 🎯 EXEMPLO PRÁTICO:

### 1. Cadastrar Material:
```
POST /diario-obras/materiais
{
    "nome_material": "Cimento",
    "quantidade": 100,
    "tipo_movimento": "entrada",
    "estoque_atual": 100,
    "estoque_minimo": 20
}
```

### 2. Criar Atividade:
```
POST /diario-obras/atividades
{
    "titulo": "Fundação estrutura",
    "materiais": ["Cimento: 10"]
}
```

### 3. Concluir Atividade:
```
PUT /diario-obras/atividades/1
{
    "status": "concluido"
}

✅ Sistema automaticamente:
   - Baixa estoque: 100 → 90
   - Cria registro SAÍDA
   - Verifica se precisa alertar
```

## ⚠️ REGRAS DE NEGÓCIO:

### 1. Validação de Estoque
- ✅ Verifica se tem estoque suficiente antes de consumir
- ❌ Se insuficiente: lança exceção

### 2. Registro de Saída
- ✅ Cria registro automático de SAÍDA
- ✅ Tipo: consumo da atividade
- ✅ Timestamp automático

### 3. Atualização de Estoque
- ✅ Estoque atual diminui automaticamente
- ✅ Mantém valores mín/máx
- ✅ Preserva alertas configurados

### 4. Alertas
- ✅ Verifica estoque após consumo
- ✅ Se ficar baixo: gera alerta
- ✅ Se ficar crítico: alerta urgente

## 🧪 COMO TESTAR:

### 1. Criar Material de Teste:
```bash
http://localhost:3000/diario-obras/materiais/create

Material: Tijolo
Estoque Atual: 1000
Estoque Mínimo: 200
Estoque Máximo: 2000
```

### 2. Criar Atividade:
```bash
http://localhost:3000/diario-obras/atividades/create

Título: Construir parede
Materiais: Tijolo (vinculado)
Quantidade necessária: 500
```

### 3. Concluir Atividade:
```bash
http://localhost:3000/diario-obras/atividades/{id}/edit

Status: Concluído

✅ Sistema automaticamente:
   - Tijolo: 1000 → 500
   - Registro de SAÍDA criado
   - Alerta NÃO dispara (500 > 200)
```

### 4. Verificar Resultado:
```sql
SELECT nome_material, estoque_atual, estoque_minimo 
FROM material_obras 
WHERE nome_material = 'Tijolo';

-- Resultado esperado:
-- estoque_atual: 500
```

## 📊 STATUS DO SISTEMA:

| Funcionalidade | Status |
|---------------|--------|
| Baixa automática | ✅ Implementado |
| Validação de estoque | ✅ Implementado |
| Registro de saída | ✅ Automático |
| Alertas de baixo estoque | ✅ Automático |
| Mensagens de feedback | ✅ Implementado |

## 🎯 VANTAGENS:

✅ **Automático**: Não precisa cadastrar saída manualmente  
✅ **Rastreável**: Registra todas as saídas  
✅ **Seguro**: Valida estoque antes de consumir  
✅ **Inteligente**: Alerta quando estoque baixo  
✅ **Auditável**: Registro completo de movimentações  

---

**Implementado em**: 28/10/2025  
**Branch**: `feature/funcionalidades-essenciais-estoque`  
**Commit**: `a621a23`

