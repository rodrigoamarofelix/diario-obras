# 🔑 Como Pegar a Senha do Mailtrap

## 📋 **Passo a Passo**

### **1. Login no Mailtrap**
- Acesse: https://mailtrap.io/
- Faça login na sua conta

### **2. Ir para Settings**
```
Menu lateral esquerdo > Email Testing > Inboxes
```

### **3. Selecionar Sua Inbox**
- Clique na inbox "My Sandbox" (ou a que você usa)

### **4. Ir para SMTP Settings**
- Clique na aba **"SMTP Settings"** ou **"Integration"**
- Vai aparecer algo assim:

```
SMTP Settings:
Host: sandbox.smtp.mailtrap.io
Port: 2525
Username: 4d6f41975016a4
Password: ******** ← Esta é a senha oculta
```

### **5. Ver a Senha Completa**

**Opção A:** Se tiver botão "Show" ou "👁"
- Clique no botão
- A senha será revelada
- Copie a senha completa

**Opção B:** Se não tiver botão
- A senha pode estar em outro lugar
- Procure por "View API token" ou similar

**Opção C:** Criar nova senha
- Se não conseguir ver a senha
- Pode haver opção para "Generate new password"
- Crie uma nova e copie

## 🎯 **Onde Deve Estar**

```
Mailtrap Dashboard
├── Email Testing
    └── Inboxes
        └── My Sandbox (clique aqui)
            └── SMTP Settings ← AQUI
                ├── Host: sandbox.smtp.mailtrap.io
                ├── Port: 2525
                ├── Username: 4d6f41975016a4
                └── Password: ← SUA SENHA AQUI
```

## 🔍 **Dicas**

1. **Senha oculta:** Se estiver com `********`
   - Procure botão "Show" ou "👁" ao lado

2. **Não consegue ver:**
   - Verifique se está na aba certa (SMTP Settings)
   - Tente clicar no campo de senha

3. **Senha diferente:**
   - Username pode ter senha diferente
   - Verifique se está copiando do lugar certo

## 📝 **Depois de Copiar**

Atualize o `.env`:

```env
MAIL_PASSWORD=aqui_vai_a_senha_completa_que_você_copiou
```

## ⚠️ **Importante**

- ✅ A senha completa deve ter caracteres alfanuméricos
- ✅ É alfanumérica (letras e números)
- ✅ Copie exatamente como aparece (case-sensitive)

## 🧪 **Verificar se Funcionou**

Depois de colar a senha, teste:

```bash
# Limpar config
php artisan config:clear

# Testar
php artisan tinker
Mail::raw('Teste', function($m) {
    $m->to('test@test.com')->subject('Teste');
});
```

Se funcionar, você verá o email no Mailtrap inbox!


