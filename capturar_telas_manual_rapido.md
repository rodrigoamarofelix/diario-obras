# 🚀 Captura Rápida de Telas - Guia Simplificado

## ⚡ Método SUPER Rápido (Sem instalar nada)

### Usando a Extensão GoFullPage (Recomendado)

1. **Instale a extensão GoFullPage** no Chrome:
   - https://chrome.google.com/webstore/detail/gofullpage-full-page-scre/

2. **Acesse cada URL** e capture:
   - Clique no ícone da extensão
   - Salve a imagem

3. **Salve com os nomes sugeridos**

---

## 📋 Lista Completa de URLs para Capturar

### Passo 1: Login
```
http://localhost:3000/
```
👉 Salve como: `01_login.png`

### Passo 2: Acesse logado
```
http://localhost:3000/profile
```
👉 Salve como: `02_perfil.png`

### Passo 3: Continuar...
```
http://localhost:3000/two-factor → 03_2fa.png
http://localhost:3000/dashboard → 04_dashboard.png
http://localhost:3000/users → 05_usuarios.png
http://localhost:3000/user-approvals → 06_aprovacao.png
http://localhost:3000/auditoria → 07_auditoria.png
http://localhost:3000/backup → 08_backup.png
http://localhost:3000/funcoes → 09_funcoes.png
http://localhost:3000/empresas → 10_empresas.png
http://localhost:3000/lotacao → 11_lotacoes.png
http://localhost:3000/pessoa → 12_pessoas.png
http://localhost:3000/contrato → 13_contratos.png
http://localhost:3000/catalogo → 14_catalogos.png
http://localhost:3000/medicao → 15_medicoes.png
http://localhost:3000/pagamento → 16_pagamentos.png
http://localhost:3000/diario-obras → 17_dashboard_obras.png
http://localhost:3000/diario-obras/projetos → 18_projetos.png
http://localhost:3000/diario-obras/equipe → 19_equipes.png
http://localhost:3000/diario-obras/atividades → 20_atividades.png
http://localhost:3000/diario-obras/materiais → 21_materiais.png
http://localhost:3000/diario-obras/fotos → 22_fotos.png
http://localhost:3000/diario-obras/relatorios → 23_relatorios_obras.png
http://localhost:3000/exports → 24_exportacao.png
http://localhost:3000/workflow → 25_workflow.png
http://localhost:3000/search → 26_busca.png
http://localhost:3000/notificacoes → 27_notificacoes.png
http://localhost:3000/reports → 28_relatorios.png
```

---

## 🎯 Script de Navegação Automatizada (Chrome DevTools)

Crie um arquivo JavaScript e execute no Console do Chrome:

```javascript
// Cole isso no Console do Chrome
const baseUrl = 'http://localhost:3000';
const telas = [
  {url: '/', nome: '01_login'},
  {url: '/profile', nome: '02_perfil'},
  {url: '/two-factor', nome: '03_2fa'},
  {url: '/dashboard', nome: '04_dashboard'},
  {url: '/users', nome: '05_usuarios'},
  {url: '/user-approvals', nome: '06_aprovacao'},
  {url: '/auditoria', nome: '07_auditoria'},
  {url: '/backup', nome: '08_backup'},
  {url: '/funcoes', nome: '09_funcoes'},
  {url: '/empresas', nome: '10_empresas'},
  {url: '/lotacao', nome: '11_lotacoes'},
  {url: '/pessoa', nome: '12_pessoas'},
  {url: '/contrato', nome: '13_contratos'},
  {url: '/catalogo', nome: '14_catalogos'},
  {url: '/medicao', nome: '15_medicoes'},
  {url: '/pagamento', nome: '16_pagamentos'},
  {url: '/diario-obras', nome: '17_dashboard_obras'},
  {url: '/diario-obras/projetos', nome: '18_projetos'},
  {url: '/diario-obras/equipe', nome: '19_equipes'},
  {url: '/diario-obras/atividades', nome: '20_atividades'},
  {url: '/diario-obras/materiais', nome: '21_materiais'},
  {url: '/diario-obras/fotos', nome: '22_fotos'},
  {url: '/diario-obras/relatorios', nome: '23_relatorios_obras'},
  {url: '/exports', nome: '24_exportacao'},
  {url: '/workflow', nome: '25_workflow'},
  {url: '/search', nome: '26_busca'},
  {url: '/notificacoes', nome: '27_notificacoes'},
  {url: '/reports', nome: '28_relatorios'}
];

// Navegar automaticamente
let index = 0;
function proximaTela() {
  if (index < telas.length) {
    const tela = telas[index];
    console.log(`📸 ${tela.nome} - ${index + 1}/28`);
    window.location.href = baseUrl + tela.url;
    index++;
    setTimeout(proximaTela, 5000); // 5 segundos por tela
  }
}
proximaTela();
```

---

## 🔥 Método Mais Rápido - Link Direto

Clique nos links abaixo para abrir cada tela:

### Autenticação
- [Tela de Login](http://localhost:3000/) → 01_login.png
- [Perfil](http://localhost:3000/profile) → 02_perfil.png
- [2FA](http://localhost:3000/two-factor) → 03_2fa.png

### Dashboard
- [Dashboard](http://localhost:3000/dashboard) → 04_dashboard.png

### Administrativo
- [Usuários](http://localhost:3000/users) → 05_usuarios.png
- [Aprovação](http://localhost:3000/user-approvals) → 06_aprovacao.png
- [Auditoria](http://localhost:3000/auditoria) → 07_auditoria.png
- [Backup](http://localhost:3000/backup) → 08_backup.png

### Parametrização
- [Funções](http://localhost:3000/funcoes) → 09_funcoes.png
- [Empresas](http://localhost:3000/empresas) → 10_empresas.png
- [Lotações](http://localhost:3000/lotacao) → 11_lotacoes.png
- [Pessoas](http://localhost:3000/pessoa) → 12_pessoas.png
- [Contratos](http://localhost:3000/contrato) → 13_contratos.png
- [Catálogos](http://localhost:3000/catalogo) → 14_catalogos.png
- [Medições](http://localhost:3000/medicao) → 15_medicoes.png
- [Pagamentos](http://localhost:3000/pagamento) → 16_pagamentos.png

### Diário de Obras
- [Dashboard Obras](http://localhost:3000/diario-obras) → 17_dashboard_obras.png
- [Projetos](http://localhost:3000/diario-obras/projetos) → 18_projetos.png
- [Equipes](http://localhost:3000/diario-obras/equipe) → 19_equipes.png
- [Atividades](http://localhost:3000/diario-obras/atividades) → 20_atividades.png
- [Materiais](http://localhost:3000/diario-obras/materiais) → 21_materiais.png
- [Fotos](http://localhost:3000/diario-obras/fotos) → 22_fotos.png
- [Relatórios](http://localhost:3000/diario-obras/relatorios) → 23_relatorios_obras.png

### Funcionalidades Avançadas
- [Exportação](http://localhost:3000/exports) → 24_exportacao.png
- [Workflow](http://localhost:3000/workflow) → 25_workflow.png
- [Busca](http://localhost:3000/search) → 26_busca.png
- [Notificações](http://localhost:3000/notificacoes) → 27_notificacoes.png
- [Relatórios Gerais](http://localhost:3000/reports) → 28_relatorios.png

---

## ✅ Depois de Capturar

1. Edite `documentacao_com_prints.html`
2. Troque cada placeholder por `<img src="01_login.png" alt="Login">`
3. Gere o PDF (Ctrl+P → Salvar como PDF)

