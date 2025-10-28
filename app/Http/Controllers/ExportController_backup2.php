<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\Contrato;
use App\Models\Medicao;
use App\Models\Pagamento;
use App\Models\User;
use App\Models\Pessoa;
use App\Models\Lotacao;
use App\Models\Catalogo;
use App\Models\Auditoria;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ExportController extends Controller
{
    /**
     * Exibir página de exportação
     */
    public function index()
    {
        return view('exports.index');
    }

    /**
     * Exportar contratos para PDF
     */
    public function contratosPdf(Request $request)
    {
        $filtros = $this->getFiltros($request);
        $contratos = $this->getContratos($filtros);

        $pdf = Pdf::loadView('exports.pdf.contratos', [
            'contratos' => $contratos,
            'filtros' => $filtros,
            'dataExportacao' => now(),
        ]);

        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('SGC_Contratos_' . now()->format('Y-m-d_H-i-s') . '.pdf');
    }

    /**
     * Exportar contratos para Excel (CSV)
     */
    public function contratosExcel(Request $request)
    {
        $filtros = $this->getFiltros($request);
        $contratos = $this->getContratos($filtros);

        $filename = 'SGC_Contratos_' . now()->format('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function() use ($contratos) {
            $file = fopen('php://output', 'w');

            // BOM para Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Headers
            fputcsv($file, ['Número', 'Descrição', 'Data Início', 'Data Fim', 'Status', 'Gestor', 'Fiscal', 'Criado em']);

            // Dados
            foreach ($contratos as $contrato) {
                fputcsv($file, [
                    $contrato->numero,
                    $contrato->descricao,
                    $contrato->data_inicio ? $contrato->data_inicio->format('d/m/Y') : '',
                    $contrato->data_fim ? $contrato->data_fim->format('d/m/Y') : '',
                    ucfirst($contrato->status),
                    $contrato->gestor->nome ?? 'N/A',
                    $contrato->fiscal->nome ?? 'N/A',
                    $contrato->created_at->format('d/m/Y H:i'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Exportar medições para PDF
     */
    public function medicoesPdf(Request $request)
    {
        $filtros = $this->getFiltros($request);
        $medicoes = $this->getMedicoes($filtros);

        $pdf = Pdf::loadView('exports.pdf.medicoes', [
            'medicoes' => $medicoes,
            'filtros' => $filtros,
            'dataExportacao' => now(),
        ]);

        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('SGC_Medicoes_' . now()->format('Y-m-d_H-i-s') . '.pdf');
    }

    /**
     * Exportar medições para Excel (CSV)
     */
    public function medicoesExcel(Request $request)
    {
        $filtros = $this->getFiltros($request);
        $medicoes = $this->getMedicoes($filtros);

        $filename = 'SGC_Medicoes_' . now()->format('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function() use ($medicoes) {
            $file = fopen('php://output', 'w');

            // BOM para Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Headers
            fputcsv($file, ['Número', 'Contrato', 'Catálogo', 'Lotação', 'Data Medição', 'Quantidade', 'Valor Unitário', 'Valor Total', 'Status']);

            // Dados
            foreach ($medicoes as $medicao) {
                fputcsv($file, [
                    $medicao->numero_medicao ?? '',
                    $medicao->contrato->numero ?? 'N/A',
                    $medicao->catalogo->nome ?? 'N/A',
                    $medicao->lotacao->nome ?? 'N/A',
                    $medicao->data_medicao ? $medicao->data_medicao->format('d/m/Y') : '',
                    $medicao->quantidade ?? 0,
                    'R$ ' . number_format($medicao->valor_unitario ?? 0, 2, ',', '.'),
                    'R$ ' . number_format($medicao->valor_total ?? 0, 2, ',', '.'),
                    ucfirst($medicao->status ?? ''),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Exportar pagamentos para PDF
     */
    public function pagamentosPdf(Request $request)
    {
        $filtros = $this->getFiltros($request);
        $pagamentos = $this->getPagamentos($filtros);

        $pdf = Pdf::loadView('exports.pdf.pagamentos', [
            'pagamentos' => $pagamentos,
            'filtros' => $filtros,
            'dataExportacao' => now(),
        ]);

        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('SGC_Pagamentos_' . now()->format('Y-m-d_H-i-s') . '.pdf');
    }

    /**
     * Exportar pagamentos para Excel (CSV)
     */
    public function pagamentosExcel(Request $request)
    {
        $filtros = $this->getFiltros($request);
        $pagamentos = $this->getPagamentos($filtros);

        $filename = 'SGC_Pagamentos_' . now()->format('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function() use ($pagamentos) {
            $file = fopen('php://output', 'w');

            // BOM para Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Headers
            fputcsv($file, ['Número', 'Medição', 'Contrato', 'Data Pagamento', 'Valor', 'Status', 'Documento Redmine']);

            // Dados
            foreach ($pagamentos as $pagamento) {
                fputcsv($file, [
                    $pagamento->numero_pagamento ?? '',
                    $pagamento->medicao->numero_medicao ?? 'N/A',
                    $pagamento->medicao->contrato->numero ?? 'N/A',
                    $pagamento->data_pagamento ? $pagamento->data_pagamento->format('d/m/Y') : '',
                    'R$ ' . number_format($pagamento->valor_pagamento ?? 0, 2, ',', '.'),
                    ucfirst($pagamento->status ?? ''),
                    $pagamento->documento_redmine ?? 'N/A',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Exportar relatório financeiro completo
     */
    public function relatorioFinanceiroPdf(Request $request)
    {
        $filtros = $this->getFiltros($request);

        $dados = [
            'contratos' => $this->getContratos($filtros),
            'medicoes' => $this->getMedicoes($filtros),
            'pagamentos' => $this->getPagamentos($filtros),
            'resumo' => $this->getResumoFinanceiro($filtros),
            'filtros' => $filtros,
            'dataExportacao' => now(),
        ];

        $pdf = Pdf::loadView('exports.pdf.relatorio-financeiro', $dados);
        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('SGC_Relatorio_Financeiro_' . now()->format('Y-m-d_H-i-s') . '.pdf');
    }

    /**
     * Obter filtros da requisição
     */
    private function getFiltros(Request $request)
    {
        return [
            'data_inicio' => $request->get('data_inicio'),
            'data_fim' => $request->get('data_fim'),
            'status' => $request->get('status'),
            'lotacao_id' => $request->get('lotacao_id'),
            'contrato_id' => $request->get('contrato_id'),
        ];
    }

    /**
     * Obter contratos com filtros
     */
    private function getContratos($filtros)
    {
        $query = Contrato::with(['gestor', 'fiscal']);

        if ($filtros['data_inicio']) {
            $query->where('data_inicio', '>=', $filtros['data_inicio']);
        }

        if ($filtros['data_fim']) {
            $query->where('data_fim', '<=', $filtros['data_fim']);
        }

        if ($filtros['status']) {
            $query->where('status', $filtros['status']);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Obter medições com filtros
     */
    private function getMedicoes($filtros)
    {
        $query = Medicao::with(['contrato', 'catalogo', 'lotacao', 'usuario']);

        if ($filtros['data_inicio']) {
            $query->where('data_medicao', '>=', $filtros['data_inicio']);
        }

        if ($filtros['data_fim']) {
            $query->where('data_medicao', '<=', $filtros['data_fim']);
        }

        if ($filtros['status']) {
            $query->where('status', $filtros['status']);
        }

        if ($filtros['contrato_id']) {
            $query->where('contrato_id', $filtros['contrato_id']);
        }

        if ($filtros['lotacao_id']) {
            $query->where('lotacao_id', $filtros['lotacao_id']);
        }

        return $query->orderBy('data_medicao', 'desc')->get();
    }

    /**
     * Obter pagamentos com filtros
     */
    private function getPagamentos($filtros)
    {
        $query = Pagamento::with(['medicao.contrato', 'medicao.catalogo', 'medicao.lotacao', 'usuario']);

        if ($filtros['data_inicio']) {
            $query->where('data_pagamento', '>=', $filtros['data_inicio']);
        }

        if ($filtros['data_fim']) {
            $query->where('data_pagamento', '<=', $filtros['data_fim']);
        }

        if ($filtros['status']) {
            $query->where('status', $filtros['status']);
        }

        if ($filtros['contrato_id']) {
            $query->whereHas('medicao', function($q) use ($filtros) {
                $q->where('contrato_id', $filtros['contrato_id']);
            });
        }

        if ($filtros['lotacao_id']) {
            $query->whereHas('medicao', function($q) use ($filtros) {
                $q->where('lotacao_id', $filtros['lotacao_id']);
            });
        }

        return $query->orderBy('data_pagamento', 'desc')->get();
    }

    /**
     * Obter resumo financeiro
     */
    private function getResumoFinanceiro($filtros)
    {
        $medicoesQuery = Medicao::query();
        $pagamentosQuery = Pagamento::query();

        if ($filtros['data_inicio']) {
            $medicoesQuery->where('data_medicao', '>=', $filtros['data_inicio']);
            $pagamentosQuery->where('data_pagamento', '>=', $filtros['data_inicio']);
        }

        if ($filtros['data_fim']) {
            $medicoesQuery->where('data_medicao', '<=', $filtros['data_fim']);
            $pagamentosQuery->where('data_pagamento', '<=', $filtros['data_fim']);
        }

        return [
            'total_medicoes' => $medicoesQuery->count(),
            'valor_total_medicoes' => $medicoesQuery->sum('valor_total'),
            'total_pagamentos' => $pagamentosQuery->count(),
            'valor_total_pagamentos' => $pagamentosQuery->sum('valor_pagamento'),
            'medicoes_por_status' => $medicoesQuery->selectRaw('status, count(*) as total, sum(valor_total) as valor')
                ->groupBy('status')
                ->get(),
            'pagamentos_por_status' => $pagamentosQuery->selectRaw('status, count(*) as total, sum(valor_pagamento) as valor')
                ->groupBy('status')
                ->get(),
        ];
    }
}

/*
 * Classes de Export para Excel - REMOVIDAS TEMPORARIAMENTE
 * Para habilitar Excel, instale: composer require maatwebsite/excel
 *
 * Copie as classes ContratosExport, MedicoesExport e PagamentosExport
 * de ExportController_original.php
 */
