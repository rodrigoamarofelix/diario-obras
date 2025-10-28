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
// PDF desabilitado temporariamente - use HTML ou instale: composer require barryvdh/laravel-dompdf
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

        // Retornar view HTML para impressão
        return view('exports.print.contratos', [
            'contratos' => $contratos,
            'filtros' => $filtros,
            'dataExportacao' => now(),
        ]);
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
            'Content-Type' => 'text/csv; charset=UTF-8',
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
                $dataInicio = $contrato->data_inicio;
                $dataFim = $contrato->data_fim;
                $dataCriado = $contrato->created_at;

                if (!is_object($dataInicio)) {
                    $dataInicio = $dataInicio ? Carbon::parse($dataInicio) : null;
                }
                if (!is_object($dataFim)) {
                    $dataFim = $dataFim ? Carbon::parse($dataFim) : null;
                }
                if (!is_object($dataCriado)) {
                    $dataCriado = $dataCriado ? Carbon::parse($dataCriado) : null;
                }

                fputcsv($file, [
                    $contrato->numero,
                    $contrato->descricao,
                    $dataInicio ? $dataInicio->format('d/m/Y') : '',
                    $dataFim ? $dataFim->format('d/m/Y') : '',
                    ucfirst($contrato->status),
                    $contrato->gestor ? $contrato->gestor->nome : 'N/A',
                    $contrato->fiscal ? $contrato->fiscal->nome : 'N/A',
                    $dataCriado ? $dataCriado->format('d/m/Y H:i') : '',
                ], ';');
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

        // Retornar view HTML para impressão
        return view('exports.print.medicoes', [
            'medicoes' => $medicoes,
            'filtros' => $filtros,
            'dataExportacao' => now(),
        ]);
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
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function() use ($medicoes) {
            $file = fopen('php://output', 'w');

            // BOM para Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Headers
            fputcsv($file, ['Número', 'Contrato', 'Catálogo', 'Lotação', 'Data Medição', 'Quantidade', 'Valor Unitário', 'Valor Total', 'Status'], ';');

            // Dados
            foreach ($medicoes as $medicao) {
                $dataMedicao = $medicao->data_medicao;
                if (!is_object($dataMedicao) && $dataMedicao) {
                    $dataMedicao = Carbon::parse($dataMedicao);
                }

                fputcsv($file, [
                    $medicao->numero_medicao ?? '',
                    $medicao->contrato ? $medicao->contrato->numero : 'N/A',
                    $medicao->catalogo ? $medicao->catalogo->nome : 'N/A',
                    $medicao->lotacao ? $medicao->lotacao->nome : 'N/A',
                    ($dataMedicao && is_object($dataMedicao)) ? $dataMedicao->format('d/m/Y') : '',
                    $medicao->quantidade ?? 0,
                    'R$ ' . number_format($medicao->valor_unitario ?? 0, 2, ',', '.'),
                    'R$ ' . number_format($medicao->valor_total ?? 0, 2, ',', '.'),
                    ucfirst($medicao->status ?? ''),
                ], ';');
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

        // Retornar view HTML para impressão
        return view('exports.print.pagamentos', [
            'pagamentos' => $pagamentos,
            'filtros' => $filtros,
            'dataExportacao' => now(),
        ]);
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
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function() use ($pagamentos) {
            $file = fopen('php://output', 'w');

            // BOM para Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Headers
            fputcsv($file, ['Número', 'Medição', 'Contrato', 'Data Pagamento', 'Valor', 'Status', 'Documento Redmine'], ';');

            // Dados
            foreach ($pagamentos as $pagamento) {
                $dataPagamento = $pagamento->data_pagamento;
                if (!is_object($dataPagamento) && $dataPagamento) {
                    $dataPagamento = Carbon::parse($dataPagamento);
                }

                fputcsv($file, [
                    $pagamento->numero_pagamento ?? '',
                    $pagamento->medicao ? $pagamento->medicao->numero_medicao : 'N/A',
                    $pagamento->medicao && $pagamento->medicao->contrato ? $pagamento->medicao->contrato->numero : 'N/A',
                    ($dataPagamento && is_object($dataPagamento)) ? $dataPagamento->format('d/m/Y') : '',
                    'R$ ' . number_format($pagamento->valor_pagamento ?? 0, 2, ',', '.'),
                    ucfirst($pagamento->status ?? ''),
                    $pagamento->documento_redmine ?? 'N/A',
                ], ';');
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

        // Retornar view HTML para impressão
        return view('exports.print.relatorio-financeiro', $dados);
    }

    /**
     * Obter filtros da requisição
     */
    private function getFiltros(Request $request)
    {
        // Ignorar filtros de data se não informados ou se vazios
        $dataInicio = $request->get('data_inicio');
        $dataFim = $request->get('data_fim');

        // Se a data fim está no futuro (2025), ignorar filtros
        if ($dataFim && strtotime($dataFim) > strtotime('2024-12-31')) {
            $dataInicio = null;
            $dataFim = null;
        }

        return [
            'data_inicio' => $dataInicio,
            'data_fim' => $dataFim,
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
        // Debug: verificar se está recebendo dados
        \Log::info('Filtros recebidos:', $filtros);

        $query = Contrato::with(['gestor', 'fiscal']);

        // Aplicar filtros apenas se realmente informados e válidos
        if (!empty($filtros['data_inicio']) && $filtros['data_inicio'] !== 'null' && $filtros['data_inicio'] !== '') {
            $query->where('data_inicio', '>=', $filtros['data_inicio']);
        }

        if (!empty($filtros['data_fim']) && $filtros['data_fim'] !== 'null' && $filtros['data_fim'] !== '') {
            $query->where('data_fim', '<=', $filtros['data_fim']);
        }

        if (!empty($filtros['status']) && $filtros['status'] !== 'todos' && $filtros['status'] !== 'null' && $filtros['status'] !== '') {
            $query->where('status', $filtros['status']);
        }

        $resultado = $query->orderBy('created_at', 'desc')->limit(100)->get();

        \Log::info('Contratos encontrados: ' . $resultado->count());

        return $resultado;
    }

    /**
     * Obter medições com filtros
     */
    private function getMedicoes($filtros)
    {
        $query = Medicao::with(['contrato', 'catalogo', 'lotacao', 'usuario']);

        if (!empty($filtros['data_inicio']) && $filtros['data_inicio'] !== 'null' && $filtros['data_inicio'] !== '') {
            $query->where('data_medicao', '>=', $filtros['data_inicio']);
        }

        if (!empty($filtros['data_fim']) && $filtros['data_fim'] !== 'null' && $filtros['data_fim'] !== '') {
            $query->where('data_medicao', '<=', $filtros['data_fim']);
        }

        if (!empty($filtros['status']) && $filtros['status'] !== 'todos' && $filtros['status'] !== 'null' && $filtros['status'] !== '') {
            $query->where('status', $filtros['status']);
        }

        if (!empty($filtros['contrato_id']) && $filtros['contrato_id'] !== 'null' && $filtros['contrato_id'] !== '') {
            $query->where('contrato_id', $filtros['contrato_id']);
        }

        if (!empty($filtros['lotacao_id']) && $filtros['lotacao_id'] !== 'null' && $filtros['lotacao_id'] !== '') {
            $query->where('lotacao_id', $filtros['lotacao_id']);
        }

        return $query->orderBy('created_at', 'desc')->limit(100)->get();
    }

    /**
     * Obter pagamentos com filtros
     */
    private function getPagamentos($filtros)
    {
        $query = Pagamento::with(['medicao.contrato', 'medicao.catalogo', 'medicao.lotacao', 'usuario']);

        if (!empty($filtros['data_inicio']) && $filtros['data_inicio'] !== 'null' && $filtros['data_inicio'] !== '') {
            $query->where('data_pagamento', '>=', $filtros['data_inicio']);
        }

        if (!empty($filtros['data_fim']) && $filtros['data_fim'] !== 'null' && $filtros['data_fim'] !== '') {
            $query->where('data_pagamento', '<=', $filtros['data_fim']);
        }

        if (!empty($filtros['status']) && $filtros['status'] !== 'todos' && $filtros['status'] !== 'null' && $filtros['status'] !== '') {
            $query->where('status', $filtros['status']);
        }

        if (!empty($filtros['contrato_id']) && $filtros['contrato_id'] !== 'null' && $filtros['contrato_id'] !== '') {
            $query->whereHas('medicao', function($q) use ($filtros) {
                $q->where('contrato_id', $filtros['contrato_id']);
            });
        }

        if (!empty($filtros['lotacao_id']) && $filtros['lotacao_id'] !== 'null' && $filtros['lotacao_id'] !== '') {
            $query->whereHas('medicao', function($q) use ($filtros) {
                $q->where('lotacao_id', $filtros['lotacao_id']);
            });
        }

        return $query->orderBy('created_at', 'desc')->limit(100)->get();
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

    /**
     * Exportar usuários para PDF
     */
    public function usuariosPdf(Request $request)
    {
        $usuarios = User::orderBy('name')->get();

        return view('exports.print.usuarios', [
            'usuarios' => $usuarios,
            'dataExportacao' => now(),
        ]);
    }

    /**
     * Exportar usuários para Excel (CSV)
     */
    public function usuariosExcel(Request $request)
    {
        $usuarios = User::orderBy('name')->get();

        $filename = 'SGC_Usuarios_' . now()->format('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function() use ($usuarios) {
            $file = fopen('php://output', 'w');

            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, ['Nome', 'Email', 'Função', 'Lotação', 'Criado em'], ';');

            foreach ($usuarios as $usuario) {
                $dataCriado = $usuario->created_at;
                if (!is_object($dataCriado)) {
                    $dataCriado = $dataCriado ? Carbon::parse($dataCriado) : null;
                }

                fputcsv($file, [
                    $usuario->name,
                    $usuario->email,
                    $usuario->role ?? 'N/A',
                    $usuario->lotacao ? $usuario->lotacao->nome : 'N/A',
                    $dataCriado ? $dataCriado->format('d/m/Y H:i') : '',
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Exportar auditoria para PDF
     */
    public function auditoriaPdf(Request $request)
    {
        $filtros = $this->getFiltros($request);
        $auditorias = $this->getAuditorias($filtros);

        return view('exports.print.auditoria', [
            'auditorias' => $auditorias,
            'filtros' => $filtros,
            'dataExportacao' => now(),
        ]);
    }

    /**
     * Exportar auditoria para Excel (CSV)
     */
    public function auditoriaExcel(Request $request)
    {
        // Exportação Excel desabilitada - apenas PDF disponível (dados sensíveis)
        return redirect()->back()->with('error', 'Exportação Excel não disponível para auditoria. Use PDF.');
    }

    /**
     * Obter registros de auditoria
     */
    private function getAuditorias($filtros)
    {
        $query = Auditoria::with('usuario')->orderBy('created_at', 'desc');

        // Ignorar filtros de data se estiverem em datas futuras ou vazios
        if ($filtros['data_inicio'] && strtotime($filtros['data_inicio']) <= strtotime('2024-12-31')) {
            $query->where('created_at', '>=', $filtros['data_inicio']);
        }

        if ($filtros['data_fim'] && strtotime($filtros['data_fim']) <= strtotime('2024-12-31')) {
            $query->where('created_at', '<=', $filtros['data_fim']);
        }

        return $query->limit(500)->get();
    }
}

/*
 * Classes de Export para Excel - REMOVIDAS TEMPORARIAMENTE
 * Para habilitar Excel, instale: composer require maatwebsite/excel
 *
 * Copie as classes ContratosExport, MedicoesExport e PagamentosExport
 * de ExportController_original.php
 */
