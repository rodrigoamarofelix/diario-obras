# 🤖 Captura Automática de Telas

Script Python para capturar automaticamente todas as 28 telas do sistema!

## 🚀 Instalação Rápida

### 1. Instalar Playwright

```bash
# Instalar via pip
pip install playwright

# OU com pip3
pip3 install playwright

# Instalar navegadores (Chromium)
playwright install chromium
```

### 2. Configurar Credenciais

Edite o arquivo `capturar_telas_automatico.py` e altere as linhas:

```python
EMAIL = "seu_email@exemplo.com"  # Seu email de login
PASSWORD = "sua_senha"  # Sua senha
BASE_URL = "http://localhost:8000"  # URL do sistema
```

## 🎯 Execução

### Opção 1: Execução Simples

```bash
python3 capturar_telas_automatico.py
```

### Opção 2: Execução com Permissão

```bash
chmod +x capturar_telas_automatico.py
./capturar_telas_automatico.py
```

## 📋 O que o Script Faz

1. ✅ Abre o navegador automaticamente
2. ✅ Faz login no sistema
3. ✅ Navega por todas as 28 telas
4. ✅ Captura screenshot de cada tela
5. ✅ Salva em pasta organizada (ex: `screenshots_20250115_143022/`)
6. ✅ Gera numeração correta (01_login.png até 28_relatorios.png)

## 📸 Telas Capturadas Automaticamente

### ✅ Autenticação (3 telas)
- 01_login.png
- 02_perfil.png
- 03_2fa.png

### ✅ Dashboard (1 tela)
- 04_dashboard.png

### ✅ Administrativo (4 telas)
- 05_usuarios.png
- 06_aprovacao.png
- 07_auditoria.png
- 08_backup.png

### ✅ Parametrização (8 telas)
- 09_funcoes.png
- 10_empresas.png
- 11_lotacoes.png
- 12_pessoas.png
- 13_contratos.png
- 14_catalogos.png
- 15_medicoes.png
- 16_pagamentos.png

### ✅ Diário de Obras (7 telas)
- 17_dashboard_obras.png
- 18_projetos.png
- 19_equipes.png
- 20_atividades.png
- 21_materiais.png
- 22_fotos.png
- 23_relatorios_obras.png

### ✅ Funcionalidades Avançadas (5 telas)
- 24_exportacao.png
- 25_workflow.png
- 26_busca.png
- 27_notificacoes.png
- 28_relatorios.png

## 🔧 Requisitos

- Python 3.7+
- Playwright
- Chromium (instalado automaticamente)
- Sistema em execução (`php artisan serve` ou similar)

## ⚙️ Comandos Úteis

### Verificar Playwright instalado
```bash
python3 -c "import playwright; print('✅ Playwright instalado')"
```

### Instalar apenas o navegador
```bash
playwright install chromium
```

### Executar com mais logs
```bash
python3 capturar_telas_automatico.py --verbose
```

## 🐛 Resolução de Problemas

### Erro: "playwright not found"
```bash
pip install playwright
playwright install chromium
```

### Erro: "Login failed"
- Verifique email e senha no arquivo
- Verifique se o sistema está rodando
- Verifique se a URL BASE_URL está correta

### Erro: "Timeout waiting for selector"
```python
# Aumente o timeout no arquivo
await page.wait_for_selector('input[type="email"]', timeout=10000)
```

### Sistema não está rodando
```bash
# Inicie o sistema Laravel
php artisan serve
```

## 📝 Depois da Captura

1. **Mova os arquivos** para a pasta do projeto:
   ```bash
   cp screenshots_YYYYMMDD_HHMMSS/*.png ./
   ```

2. **Edite o HTML** (`documentacao_com_prints.html`):
   ```html
   <!-- Troque isto: -->
   <div class="screenshot-placeholder">📸 Adicionar print...</div>

   <!-- Por isto: -->
   <img src="01_login.png" alt="Tela de Login">
   ```

3. **Gere o PDF**:
   - Abra o HTML no navegador
   - `Ctrl + P` → Salvar como PDF

## 🎯 Alternativa: Edição em Lote

Se preferir editar todas as imagens de uma vez, use este comando para gerar as tags:

```python
import os
import glob

# Gerar tags <img> para todas as imagens
imagens = sorted(glob.glob("*.png"))
for img in imagens:
    nome = img.replace(".png", "")
    print(f'<img src="{img}" alt="{nome}">')
```

## ✨ Vantagens da Captura Automática

- ⚡ **Rápido**: Captura 28 telas em minutos
- 🎯 **Preciso**: Numeração e nomes corretos
- 📐 **Uniforme**: Mesma resolução (1920x1080)
- 🔄 **Repetível**: Execute quantas vezes precisar
- 🎨 **Consistente**: Mesmas condições de captura

## 📞 Ajuda

Se tiver problemas:
1. Verifique se o Playwright está instalado
2. Verifique se o sistema está rodando
3. Verifique credenciais de login
4. Veja os logs do script para identificar erros

---

**Desenvolvido para agilizar a documentação do Sistema de Diário de Obras**











