# 📧 Como Configurar Email com Mailtrap

## ❌ **Problema Atual**

Sua configuração atual:
```env
MAIL_MAILER=log  ← Envia emails para arquivo de log, não funciona
```

## ✅ **Como Configurar Corretamente**

### **1. Acessar o Mailtrap**
- Acesse: https://mailtrap.io/
- Faça login na sua conta

### **2. Obter Credenciais SMTP**

No Mailtrap:
1. Vá em **Email Testing > Inboxes**
2. Clique na sua inbox
3. Aba **SMTP Settings**
4. Copie:
   - **Host:** smtp.mailtrap.io
   - **Port:** 2525 (ou 587)
   - **Username:** (seu username)
   - **Password:** (sua password)

### **3. Atualizar `.env`**

Substitua estas linhas:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=seu_username_mailtrap_aqui
MAIL_PASSWORD=seu_password_mailtrap_aqui
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@sgl.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### **4. Exemplo Completo**

```env
# Email Configuration - Mailtrap
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME="abc123def456"  # Cole o username do Mailtrap aqui
MAIL_PASSWORD="gh789i012j"    # Cole o password do Mailtrap aqui
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@sgl.com"
MAIL_FROM_NAME="SGL - Sistema de Gestão"
```

## 🔍 **Onde Encontrar as Credenciais**

### **Opção 1: Mailtrap Dashboard**
```
1. Login em mailtrap.io
2. Email Testing > Inboxes
3. Clique no inbox "My Sandbox"
4. Aba "SMTP Settings"
5. Copiar username e password
```

### **Opção 2: API (Alternativa)**
Se usar API ao invés de SMTP:
```
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=api
MAIL_PASSWORD=sua_api_key_aqui
```

## ⚙️ **Configurações por Ambiente**

### **Desenvolvimento (Mailtrap)**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=sua_credencial_mailtrap
MAIL_PASSWORD=sua_credencial_mailtrap
MAIL_ENCRYPTION=tls
```

### **Produção (Gmail)**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=seu_email@gmail.com
MAIL_PASSWORD=sua_senha_app_gmail
MAIL_ENCRYPTION=tls
```

### **Produção (SendGrid)**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=sua_api_key_sendgrid
MAIL_ENCRYPTION=tls
```

## 🧪 **Testar Configuração**

Após configurar, teste:

```bash
# Testar envio de email
php artisan tinker

# No tinker:
Mail::raw('Teste de email', function($m) {
    $m->to('teste@teste.com')->subject('Teste');
});

# Verificar se apareceu no Mailtrap inbox
```

## 📝 **Observações Importantes**

1. **Credenciais:** Nunca compartilhe ou commite senhas no Git
2. **Porta:** Mailtrap usa 2525 ou 587 (não 1025!)
3. **Encryption:** Use `tls` para Mailtrap
4. **From Address:** Configure um email válido

## ✅ **Depois de Configurar**

1. ✅ Emails aparecerão na inbox do Mailtrap
2. ✅ Você pode ver conteúdo HTML/texto
3. ✅ Você pode clicar nos links nos emails
4. ✅ Emails de aprovação funcionarão

## ⚠️ **Atual Status**

Sua configuração atual (`MAIL_MAILER=log`) **está salvando emails em log apenas**.

Para receber emails no Mailtrap, **precisa atualizar para SMTP** com as credenciais corretas do Mailtrap.


