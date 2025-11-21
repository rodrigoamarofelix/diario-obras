# 📄 Como Gerar o PDF da Documentação

O arquivo **documentacao_telas.html** foi criado com todas as descrições das telas do sistema.

## 🎯 Opções para Gerar o PDF:

### Opção 1: Usando o Navegador (Mais Fácil) ⭐

1. Abra o arquivo `documentacao_telas.html` no navegador
2. Pressione `Ctrl + P` (ou `Cmd + P` no Mac)
3. Escolha "Salvar como PDF"
4. Clique em "Salvar"

### Opção 2: Usando Python (WeasyPrint)

Se você tem Python instalado:

```bash
# Instale a biblioteca
pip install weasyprint
# ou
pip3 install weasyprint

# Execute o script
python3 gerar_pdf.py
```

O arquivo `documentacao_telas.pdf` será gerado automaticamente.

### Opção 3: Usando wkhtmltopdf

Se você tem wkhtmltopdf instalado:

```bash
wkhtmltopdf documentacao_telas.html documentacao_telas.pdf
```

### Opção 4: Online

1. Abra o arquivo HTML no navegador
2. Use um serviço online como:
   - [HTML to PDF](https://htmlpdfapi.com/)
   - [ILovePDF](https://www.ilovepdf.com/html-to-pdf)

## 📋 Conteúdo da Documentação

A documentação inclui descrições detalhadas de:

### 🔐 Autenticação e Segurança
- Tela de Login
- Perfil do Usuário
- Autenticação 2FA

### 📊 Dashboard
- Dashboard Principal

### ⚙️ Módulo Administrativo
- Gerenciamento de Usuários
- Aprovação de Usuários
- Sistema de Auditoria
- Sistema de Backup

### ⚙️ Módulo de Parametrização
- Cadastro de Funções
- Cadastro de Empresas
- Cadastro de Lotações
- Cadastro de Pessoas
- Gestão de Contratos
- Catálogos
- Medições
- Pagamentos

### 🏗️ Módulo Diário de Obras
- Dashboard do Diário de Obras
- Gestão de Projetos
- Registro de Equipes
- Atividades de Obra
- Materiais de Obra
- Fotos de Obra
- Relatórios Avançados

### 🔧 Funcionalidades Avançadas
- Exportação de Dados
- Sistema de Workflow
- Busca Avançada
- Sistema de Notificações
- Relatórios Gerais

### ✨ Recursos Especiais
- Cálculo Automático de Horas
- Agrupamento Inteligente
- Exclusão Lógica
- Auditoria Completa
- Sistema Offline Mobile

## 📝 Informações

- **Arquivo HTML:** `documentacao_telas.html`
- **Script de Conversão:** `gerar_pdf.py`
- **Versão do Sistema:** 1.0.0 Estável
- **Data:** 26/10/2025











