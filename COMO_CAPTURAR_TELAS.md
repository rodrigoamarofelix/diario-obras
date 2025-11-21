# 📸 Como Capturar as Telas do Sistema

Para criar um documento PDF com **prints reais** de todas as telas do sistema, você precisa capturar screenshots manualmente.

## 🎯 Opção 1: Captura Manual (Mais Fácil)

### Passos:

1. **Acesse o sistema** em seu navegador

2. **Use a extensão "GoFullPage"** ou ferramenta similar:
   - [GoFullPage para Chrome](https://chrome.google.com/webstore/detail/gofullpage-full-page-scre/)
   - Ou simplesmente pressione `PrtSc` e recorte

3. **Capture cada tela na seguinte ordem:**

#### Autenticação
- [ ] Login (página inicial)
- [ ] Perfil do Usuário
- [ ] Autenticação 2FA

#### Dashboard
- [ ] Dashboard Principal

#### Administrativo
- [ ] Gerenciamento de Usuários (`/users`)
- [ ] Aprovação de Usuários (`/user-approvals`)
- [ ] Sistema de Auditoria (`/auditoria`)
- [ ] Sistema de Backup (`/backup`)

#### Parametrização
- [ ] Funções (`/funcoes`)
- [ ] Empresas (`/empresas`)
- [ ] Lotações (`/lotacao`)
- [ ] Pessoas (`/pessoa`)
- [ ] Contratos (`/contrato`)
- [ ] Catálogos (`/catalogo`)
- [ ] Medições (`/medicao`)
- [ ] Pagamentos (`/pagamento`)

#### Diário de Obras
- [ ] Dashboard do Diário (`/diario-obras`)
- [ ] Projetos (`/diario-obras/projetos`)
- [ ] Equipes (`/diario-obras/equipe`)
- [ ] Atividades (`/diario-obras/atividades`)
- [ ] Materiais (`/diario-obras/materiais`)
- [ ] Fotos (`/diario-obras/fotos`)
- [ ] Relatórios (`/diario-obras/relatorios`)

#### Funcionalidades Avançadas
- [ ] Exportação (`/exports`)
- [ ] Workflow (`/workflow`)
- [ ] Busca (`/search`)
- [ ] Notificações (`/notificacoes`)
- [ ] Relatórios Gerais (`/reports`)

## 🎯 Opção 2: Captura Automática com Ferramentas

### Usando Playwright (Recomendado)

```bash
# Instale o Playwright
pip install playwright
playwright install chromium

# Execute o script
python3 capturar_telas.py
```

### Usando Selenium

```bash
pip install selenium webdriver-manager
python3 capturar_telas_selenium.py
```

## 🎯 Opção 3: Usar Screen Capture Tools

### Ferramentas Recomendadas:
- **Flameshot** (Linux): `sudo apt install flameshot`
- **Greenshot** (Windows)
- **Xnip** (Mac)
- **Lightshot** (Multiplataforma)

## 📝 Depois de Capturar

Após capturar todas as telas:

1. **Rename as imagens** seguindo a numeração:
   ```
   01_login.png
   02_perfil.png
   03_2fa.png
   ...
   ```

2. **Crie o PDF** usando uma ferramenta online ou local:
   - [ILovePDF](https://www.ilovepdf.com/images-to-pdf)
   - [PDF24](https://tools.pdf24.org/pt/images-to-pdf)
   - LibreOffice Writer

3. **Combinar com a documentação HTML** que já está pronta

## 🎨 Dicas Importantes

- ✨ Capture telas com **dados de exemplo** (não com dados reais sensíveis)
- 📐 Use **resolução uniforme** (1920x1080 recomendado)
- 🖼️ Capture **páginas inteiras** (use scroll ou ferramenta full-page)
- 📝 Inclua **menus laterais** quando visíveis
- 🎯 Certifique-se de que os **campos estão visíveis** e legíveis

## 📊 Estrutura Final

O PDF final deve conter:

1. **Capa** com título do sistema
2. **Índice** com todas as telas
3. **Prints das telas** (uma por página)
4. **Descrição** de cada tela (você pode usar o HTML já criado como base)

## 🚀 Alternativa Rápida

Se você quer apenas documentar sem prints, o arquivo **documentacao_telas.html** já contém descrições detalhadas de todas as 28 telas principais do sistema!











