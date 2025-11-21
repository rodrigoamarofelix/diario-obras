#!/usr/bin/env python3
"""
Script para converter HTML para PDF usando weasyprint
Execute: pip install weasyprint
Depois: python3 gerar_pdf.py
"""

import sys
import os

def generate_pdf():
    try:
        from weasyprint import HTML

        # Verificar se o arquivo HTML existe
        if not os.path.exists('documentacao_telas.html'):
            print("❌ Erro: Arquivo documentacao_telas.html não encontrado")
            return False

        print("📄 Gerando PDF a partir do HTML...")

        # Converter HTML para PDF
        HTML('documentacao_telas.html').write_pdf('documentacao_telas.pdf')

        print("✅ PDF gerado com sucesso: documentacao_telas.pdf")
        return True

    except ImportError:
        print("❌ Erro: Biblioteca weasyprint não encontrada")
        print("")
        print("📦 Para instalar, execute:")
        print("   pip install weasyprint")
        print("   # ou")
        print("   pip3 install weasyprint")
        print("")
        print("💡 Alternativa: Abra documentacao_telas.html no navegador")
        print("   e salve como PDF (Ctrl+P > Salvar como PDF)")
        return False
    except Exception as e:
        print(f"❌ Erro ao gerar PDF: {e}")
        return False

if __name__ == "__main__":
    generate_pdf()











