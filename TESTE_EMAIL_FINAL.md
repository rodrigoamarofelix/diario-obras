# 🧪 Teste de Email - Passo a Passo

## 🎯 **Vamos Testar Agora**

### **1. Aprovar um Usuário para Testar**

1. Acesse: http://localhost:3000
2. Menu: Administrador > Usuários
3. Se houver usuário pendente: clique em "Editar"
4. Mude status para "Aprovado"
5. Salve

### **2. Verificar no Mailtrap**

1. Abra: https://mailtrap.io/
2. Vá em: Email Testing > Inboxes > My Sandbox
3. Procure pelo email "Conta Aprovada - SGL Sistema de Gestão"
4. Clique nele para ver o conteúdo
5. Verifique se está completo e correto

### **3. O Que Esperar**

✅ Email aparece na inbox do Mailtrap
✅ Assunto: "Conta Aprovada - SGL Sistema de Gestão"
✅ Conteúdo HTML bonito e formatado
✅ Link para acessar o sistema
✅ Informações do usuário

## 🎉 **Se Funcionou**

Parabéns! Sistema de email funcionando 100%!

## ❌ **Se Não Funcionou**

Verificar:
- Credenciais estão corretas
- Cache foi limpo
- Mailtrap inbox está ativo
- Laravel não deu erro no log

## 📋 **Comandos Úteis**

```bash
# Verificar configuração
php artisan config:show mail

# Ver logs de email
tail -f storage/logs/laravel.log | grep -i mail

# Limpar cache
php artisan config:clear
php artisan cache:clear
```

## ✅ **Sucesso Esperado**

Quando funcionar, você verá:
- ✅ Usuário aprovado no banco
- ✅ Email aparecendo no Mailtrap
- ✅ Conteúdo completo e formatado
- ✅ Sistema funcionando normalmente


