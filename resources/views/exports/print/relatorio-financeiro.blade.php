<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório Financeiro</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; padding: 20px; }
        h1 { margin-bottom: 20px; }
        .resumo { margin: 20px 0; padding: 15px; background: #f5f5f5; border-radius: 5px; }
        .resumo h2 { margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        @media print {
            body { padding: 10px; }
        }
    </style>
</head>
<body>
    <h1>Relatório Financeiro Completo</h1>
    <p><strong>Data Exportação:</strong> {{ $dataExportacao->format('d/m/Y H:i') }}</p>

    <div class="resumo">
        <h2>Resumo</h2>
        <p><strong>Total de Medições:</strong> {{ $resumo['total_medicoes'] }}</p>
        <p><strong>Valor Total Medições:</strong> R$ {{ number_format($resumo['valor_total_medicoes'] ?? 0, 2, ',', '.') }}</p>
        <p><strong>Total de Pagamentos:</strong> {{ $resumo['total_pagamentos'] }}</p>
        <p><strong>Valor Total Pagamentos:</strong> R$ {{ number_format($resumo['valor_total_pagamentos'] ?? 0, 2, ',', '.') }}</p>
    </div>

    <h2>Medições</h2>
    <table>
        <thead>
            <tr>
                <th>Número</th>
                <th>Contrato</th>
                <th>Data</th>
                <th>Valor Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($medicoes as $medicao)
            <tr>
                <td>{{ $medicao->numero_medicao ?? '' }}</td>
                <td>{{ $medicao->contrato->numero ?? 'N/A' }}</td>
                <td>{{ $medicao->data_medicao->format('d/m/Y') ?? '' }}</td>
                <td>R$ {{ number_format($medicao->valor_total ?? 0, 2, ',', '.') }}</td>
                <td>{{ ucfirst($medicao->status ?? '') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Pagamentos</h2>
    <table>
        <thead>
            <tr>
                <th>Número</th>
                <th>Data</th>
                <th>Valor</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pagamentos as $pagamento)
            <tr>
                <td>{{ $pagamento->numero_pagamento ?? '' }}</td>
                <td>{{ $pagamento->data_pagamento->format('d/m/Y') ?? '' }}</td>
                <td>R$ {{ number_format($pagamento->valor_pagamento ?? 0, 2, ',', '.') }}</td>
                <td>{{ ucfirst($pagamento->status ?? '') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>



