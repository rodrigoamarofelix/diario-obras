<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exportação - Pagamentos</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; padding: 20px; }
        h1 { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        @media print {
            body { padding: 10px; }
        }
    </style>
</head>
<body>
    <h1>Relatório de Pagamentos</h1>
    <p><strong>Data Exportação:</strong> {{ $dataExportacao->format('d/m/Y H:i') }}</p>

    @if($pagamentos && $pagamentos->count() > 0)
    <table>
        <thead>
            <tr>
                <th>Número</th>
                <th>Medição</th>
                <th>Contrato</th>
                <th>Data Pagamento</th>
                <th>Valor</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pagamentos as $pagamento)
            <tr>
                <td>{{ $pagamento->numero_pagamento ?? '' }}</td>
                <td>{{ $pagamento->medicao->numero_medicao ?? 'N/A' }}</td>
                <td>{{ $pagamento->medicao->contrato->numero ?? 'N/A' }}</td>
                <td>{{ $pagamento->data_pagamento ? \Carbon\Carbon::parse($pagamento->data_pagamento)->format('d/m/Y') : '' }}</td>
                <td>R$ {{ number_format($pagamento->valor_pagamento ?? 0, 2, ',', '.') }}</td>
                <td>{{ ucfirst($pagamento->status ?? '') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div style="padding: 20px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 5px; margin-top: 20px;">
        <p><strong>⚠️ Nenhum pagamento encontrado</strong></p>
        <p>Cadastre pagamentos no sistema antes de exportar.</p>
    </div>
    @endif

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>

