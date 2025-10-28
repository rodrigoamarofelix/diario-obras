#!/usr/bin/env python3
"""
Script para capturar automaticamente screenshots de todas as telas do sistema
Requisição: pip install playwright
            playwright install chromium

Uso: python3 capturar_telas_automatico.py
"""

import asyncio
from playwright.async_api import async_playwright
import os
from datetime import datetime

# ===== CONFIGURAÇÕES =====
BASE_URL = "http://localhost:3000"  # Altere se necessário
EMAIL = "admin@test.com"  # Seu email de login
PASSWORD = "password"  # Sua senha
OUTPUT_DIR = f"screenshots_{datetime.now().strftime('%Y%m%d_%H%M%S')}"

# Lista de todas as telas para capturar
TELAS = [
    # Autenticação (3)
    {"url": "/", "nome": "01_login", "desc": "Tela de Login"},
    {"url": "/profile", "nome": "02_perfil", "desc": "Perfil do Usuário", "require_login": True},
    {"url": "/two-factor", "nome": "03_2fa", "desc": "Autenticação 2FA", "require_login": True},

    # Dashboard (1)
    {"url": "/dashboard", "nome": "04_dashboard", "desc": "Dashboard Principal", "require_login": True},

    # Administrativo (4)
    {"url": "/users", "nome": "05_usuarios", "desc": "Gerenciamento de Usuários", "require_login": True},
    {"url": "/user-approvals", "nome": "06_aprovacao", "desc": "Aprovação de Usuários", "require_login": True},
    {"url": "/auditoria", "nome": "07_auditoria", "desc": "Sistema de Auditoria", "require_login": True},
    {"url": "/backup", "nome": "08_backup", "desc": "Sistema de Backup", "require_login": True},

    # Parametrização (8)
    {"url": "/funcoes", "nome": "09_funcoes", "desc": "Cadastro de Funções", "require_login": True},
    {"url": "/empresas", "nome": "10_empresas", "desc": "Cadastro de Empresas", "require_login": True},
    {"url": "/lotacao", "nome": "11_lotacoes", "desc": "Cadastro de Lotações", "require_login": True},
    {"url": "/pessoa", "nome": "12_pessoas", "desc": "Cadastro de Pessoas", "require_login": True},
    {"url": "/contrato", "nome": "13_contratos", "desc": "Gestão de Contratos", "require_login": True},
    {"url": "/catalogo", "nome": "14_catalogos", "desc": "Catálogos", "require_login": True},
    {"url": "/medicao", "nome": "15_medicoes", "desc": "Medições", "require_login": True},
    {"url": "/pagamento", "nome": "16_pagamentos", "desc": "Pagamentos", "require_login": True},

    # Diário de Obras (7)
    {"url": "/diario-obras", "nome": "17_dashboard_obras", "desc": "Dashboard do Diário de Obras", "require_login": True},
    {"url": "/diario-obras/projetos", "nome": "18_projetos", "desc": "Gestão de Projetos", "require_login": True},
    {"url": "/diario-obras/equipe", "nome": "19_equipes", "desc": "Registro de Equipes", "require_login": True},
    {"url": "/diario-obras/atividades", "nome": "20_atividades", "desc": "Atividades de Obra", "require_login": True},
    {"url": "/diario-obras/materiais", "nome": "21_materiais", "desc": "Materiais de Obra", "require_login": True},
    {"url": "/diario-obras/fotos", "nome": "22_fotos", "desc": "Fotos de Obra", "require_login": True},
    {"url": "/diario-obras/relatorios", "nome": "23_relatorios_obras", "desc": "Relatórios Avançados", "require_login": True},

    # Funcionalidades Avançadas (5)
    {"url": "/exports", "nome": "24_exportacao", "desc": "Exportação de Dados", "require_login": True},
    {"url": "/workflow", "nome": "25_workflow", "desc": "Sistema de Workflow", "require_login": True},
    {"url": "/search", "nome": "26_busca", "desc": "Busca Avançada", "require_login": True},
    {"url": "/notificacoes", "nome": "27_notificacoes", "desc": "Sistema de Notificações", "require_login": True},
    {"url": "/reports", "nome": "28_relatorios", "desc": "Relatórios Gerais", "require_login": True},
]

async def fazer_login(page, email, password):
    """Realiza login no sistema"""
    print("🔐 Fazendo login...")
    try:
        # Aguardar campo de email aparecer
        await page.goto(BASE_URL)
        await page.wait_for_selector('input[type="email"], input[name="email"]', timeout=5000)

        # Preencher campos de login
        email_selector = 'input[type="email"], input[name="email"]'
        password_selector = 'input[type="password"], input[name="password"]'

        await page.fill(email_selector, email)
        await page.fill(password_selector, password)

        # Clicar no botão de login
        await page.click('button[type="submit"], button[class*="login"], button[class*="btn-primary"]')

        # Aguardar redirecionamento ou carregamento
        await page.wait_for_load_state('networkidle', timeout=10000)

        # Verificar se login foi bem-sucedido
        current_url = page.url
        if '/dashboard' in current_url or '/profile' in current_url:
            print("✅ Login realizado com sucesso!")
            return True
        else:
            print("⚠️  Login pode ter falhado. Continuando...")
            return False
    except Exception as e:
        print(f"⚠️  Erro no login: {e}")
        return False

async def capturar_tela(page, url, nome_arquivo, desc, output_dir):
    """Captura screenshot de uma tela específica"""
    try:
        print(f"📸 Capturando: {desc} ({nome_arquivo}.png)...")

        # Navegar para a URL
        full_url = f"{BASE_URL}{url}"
        await page.goto(full_url)

        # Aguardar carregamento completo
        await page.wait_for_load_state('networkidle', timeout=10000)

        # Aguardar um pouco para animações
        await asyncio.sleep(2)

        # Capturar screenshot (página inteira)
        output_path = os.path.join(output_dir, f"{nome_arquivo}.png")
        await page.screenshot(path=output_path, full_page=True)

        print(f"✅ Salvo: {output_path}")
        return True

    except Exception as e:
        print(f"❌ Erro ao capturar {url}: {e}")
        return False

async def main():
    """Função principal"""
    print("="*60)
    print("📸 CAPTURA AUTOMÁTICA DE TELAS DO SISTEMA")
    print("="*60)

    # Criar diretório de saída
    os.makedirs(OUTPUT_DIR, exist_ok=True)
    print(f"\n📁 Screenshots serão salvos em: {OUTPUT_DIR}")

    # Perguntar credenciais se não estiverem configuradas
    email = EMAIL
    password = PASSWORD

    if email == "admin@admin.com":
        print("\n⚠️  Configure email e senha no início do arquivo ou")
        print("   responda às perguntas abaixo:")
        email = input("Email: ").strip() or EMAIL
        password = input("Senha: ").strip() or PASSWORD

    async with async_playwright() as p:
        # Iniciar navegador
        print("\n🌐 Iniciando navegador...")
        browser = await p.chromium.launch(
            headless=False,  # Mostrar navegador
            slow_mo=500  # Slower para ver o que está acontecendo
        )

        # Criar contexto
        context = await browser.new_context(
            viewport={'width': 1920, 'height': 1080},
            device_scale_factor=1
        )

        page = await context.new_page()

        # Fazer login (exceto se for a primeira tela - login)
        logged_in = False

        # Processar cada tela
        sucesso = 0
        falhas = 0

        for i, tela in enumerate(TELAS, 1):
            # Se a tela requer login, fazer login primeiro
            if not logged_in and tela.get('require_login', False):
                logged_in = await fazer_login(page, email, password)
                if not logged_in:
                    print("⚠️  Continuando sem login...")

            # Capturar tela
            if await capturar_tela(page, tela['url'], tela['nome'], tela['desc'], OUTPUT_DIR):
                sucesso += 1
            else:
                falhas += 1

            print(f"Progresso: {i}/{len(TELAS)} telas processadas\n")

        # Fechar navegador
        await browser.close()

        # Resumo final
        print("\n" + "="*60)
        print("✅ CAPTURA CONCLUÍDA!")
        print("="*60)
        print(f"📸 Screenshots salvos: {sucesso}")
        print(f"❌ Falhas: {falhas}")
        print(f"📁 Diretório: {OUTPUT_DIR}")
        print("\n💡 Próximos passos:")
        print("1. Mova os arquivos para a pasta do projeto")
        print("2. Edite documentacao_com_prints.html")
        print("3. Descomente as linhas <img> correspondentes")
        print("4. Gere o PDF (Ctrl+P → Salvar como PDF)")

if __name__ == "__main__":
    try:
        asyncio.run(main())
    except KeyboardInterrupt:
        print("\n\n⚠️  Captura interrompida pelo usuário")
    except Exception as e:
        print(f"\n\n❌ Erro fatal: {e}")
        import traceback
        traceback.print_exc()

