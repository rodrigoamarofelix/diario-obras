#!/usr/bin/env python3
"""
Script para capturar screenshots de todas as telas do sistema
Requer: playwright ou selenium instalado

Para instalar:
    pip install playwright
    playwright install chromium

OU

    pip install selenium webdriver-manager
"""

import sys
import os
from datetime import datetime

def generate_screenshots_script():
    """Gera um script para capturar todas as telas"""

    screenshots = [
        # Autenticação
        {"url": "/", "nome": "01_login", "desc": "Tela de Login"},
        {"url": "/profile", "nome": "02_perfil", "desc": "Perfil do Usuário"},
        {"url": "/two-factor", "nome": "03_2fa", "desc": "Autenticação 2FA"},

        # Dashboard
        {"url": "/dashboard", "nome": "04_dashboard", "desc": "Dashboard Principal"},

        # Administrativo
        {"url": "/users", "nome": "05_usuarios", "desc": "Gerenciamento de Usuários"},
        {"url": "/user-approvals", "nome": "06_aprovacao", "desc": "Aprovação de Usuários"},
        {"url": "/auditoria", "nome": "07_auditoria", "desc": "Sistema de Auditoria"},
        {"url": "/backup", "nome": "08_backup", "desc": "Sistema de Backup"},

        # Parametrização
        {"url": "/funcoes", "nome": "09_funcoes", "desc": "Cadastro de Funções"},
        {"url": "/empresas", "nome": "10_empresas", "desc": "Cadastro de Empresas"},
        {"url": "/lotacao", "nome": "11_lotacoes", "desc": "Cadastro de Lotações"},
        {"url": "/pessoa", "nome": "12_pessoas", "desc": "Cadastro de Pessoas"},
        {"url": "/contrato", "nome": "13_contratos", "desc": "Gestão de Contratos"},
        {"url": "/catalogo", "nome": "14_catalogos", "desc": "Catálogos"},
        {"url": "/medicao", "nome": "15_medicoes", "desc": "Medições"},
        {"url": "/pagamento", "nome": "16_pagamentos", "desc": "Pagamentos"},

        # Diário de Obras
        {"url": "/diario-obras", "nome": "17_dashboard_obras", "desc": "Dashboard do Diário de Obras"},
        {"url": "/diario-obras/projetos", "nome": "18_projetos", "desc": "Gestão de Projetos"},
        {"url": "/diario-obras/equipe", "nome": "19_equipes", "desc": "Registro de Equipes"},
        {"url": "/diario-obras/atividades", "nome": "20_atividades", "desc": "Atividades de Obra"},
        {"url": "/diario-obras/materiais", "nome": "21_materiais", "desc": "Materiais de Obra"},
        {"url": "/diario-obras/fotos", "nome": "22_fotos", "desc": "Fotos de Obra"},
        {"url": "/diario-obras/relatorios", "nome": "23_relatorios_obras", "desc": "Relatórios Avançados"},

        # Funcionalidades Avançadas
        {"url": "/exports", "nome": "24_exportacao", "desc": "Exportação de Dados"},
        {"url": "/workflow", "nome": "25_workflow", "desc": "Sistema de Workflow"},
        {"url": "/search", "nome": "26_busca", "desc": "Busca Avançada"},
        {"url": "/notificacoes", "nome": "27_notificacoes", "desc": "Sistema de Notificações"},
        {"url": "/reports", "nome": "28_relatorios", "desc": "Relatórios Gerais"},
    ]

    base_url = input("Digite a URL base do sistema (ex: http://localhost:8000 ou https://seu-dominio.com): ").strip()
    if not base_url:
        print("❌ URL não informada. Abortando.")
        return

    output_dir = f"screenshots_{datetime.now().strftime('%Y%m%d_%H%M%S')}"
    os.makedirs(output_dir, exist_ok=True)

    script_content = f"""#!/usr/bin/env python3
import asyncio
from playwright.async_api import async_playwright
import os

BASE_URL = "{base_url}"
OUTPUT_DIR = "{output_dir}"

async def capturar_telas():
    async with async_playwright() as p:
        browser = await p.chromium.launch(headless=False)
        context = await browser.new_context(
            viewport={{'width': 1920, 'height': 1080}},
            device_scale_factor=2
        )
        page = await context.new_page()

        # Fazer login primeiro
        print("🔐 Fazendo login...")
        await page.goto(BASE_URL)
        # TODO: Adicionar código de login aqui
        # await page.fill('input[name="email"]', 'seu_email')
        # await page.fill('input[name="password"]', 'sua_senha')
        # await page.click('button[type="submit"]')
        # await page.wait_for_load_state('networkidle')

        # Capturar todas as telas
        telas = {screenshots}

        for tela in telas:
            print(f"📸 Capturando: {{tela['desc']}}...")
            try:
                await page.goto(f"{{BASE_URL}}{{tela['url']}}")
                await page.wait_for_load_state('networkidle')
                await asyncio.sleep(1)  # Aguardar animações

                output_path = os.path.join(OUTPUT_DIR, f"{{tela['nome']}}_{{tela['desc'].lower().replace(' ', '_')}}.png")
                await page.screenshot(path=output_path, full_page=True)
                print(f"✅ Salvo: {{output_path}}")
            except Exception as e:
                print(f"❌ Erro ao capturar {{tela['url']}}: {{e}}")

        await browser.close()
        print(f"\\n✅ Screenshots salvos em: {{OUTPUT_DIR}}")

if __name__ == "__main__":
    asyncio.run(capturar_telas())
"""

    script_file = "capturar_telas_automatico.py"
    with open(script_file, 'w') as f:
        f.write(script_content)

    os.chmod(script_file, 0o755)

    print(f"✅ Script criado: {script_file}")
    print(f"\n📋 Telas a serem capturadas: {len(screenshots)}")
    print("\n⚠️  IMPORTANTE:")
    print("1. Você precisa ajustar as credenciais de login no script")
    print("2. Execute: python3 capturar_telas_automatico.py")
    print("3. Ou use a ferramenta de sua escolha para capturar as telas")

if __name__ == "__main__":
    generate_screenshots_script()











