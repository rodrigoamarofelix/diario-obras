<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exportação - Medições</title>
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
    <h1>Relatório de Medições</h1>
    <p><strong>Data Exportação:</strong> {{ $dataExportacao->format('d/m/Y H:i') }}</p>

    @if($medicoes && $medicoes->count() > 0)
    <table>
        <thead>
            <tr>
                <th>Número</th>
                <th>Contrato</th>
                <th>Catálogo</th>
                <th>Data</th>
                <th>Quantidade</th>
                <th>Valor Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($medicoes as $medicao)
            <tr>
                <td>{{ $medicao->numero_medicao ?? '' }}</td>
                <td>{{ $medicao->contrato->numero ?? 'N/A' }}</td>
                <td>{{ $medicao->catalogo->nome ?? 'N/A' }}</td>
                <td>{{ $medicao->data_medicao ? \Carbon\Carbon::parse($medicao->data_medicao)->format('d/m/Y') : '' }}</td>
                <td>{{ $medicao->quantidade ?? 0 }}</td>
                <td>R$ {{ number_format($medicao->valor_total ?? 0, 2, ',', '.') }}</td>
                <td>{{ ucfirst($medicao->status ?? '') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div style="padding: 20px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 5px; margin-top: 20px;">
        <p><strong>⚠️ Nenhuma medição encontrada</strong></p>
        <p>Cadastre medições no sistema antes de exportar.</p>
    </div>
    @endif

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>

