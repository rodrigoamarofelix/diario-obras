<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exportação - Contratos</title>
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
    <h1>Relatório de Contratos</h1>
    <p><strong>Data Exportação:</strong> {{ $dataExportacao->format('d/m/Y H:i') }}</p>

    @if($contratos && $contratos->count() > 0)
    <table>
        <thead>
            <tr>
                <th>Número</th>
                <th>Descrição</th>
                <th>Data Início</th>
                <th>Data Fim</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contratos as $contrato)
            <tr>
                <td>{{ $contrato->numero }}</td>
                <td>{{ $contrato->descricao }}</td>
                <td>{{ \Carbon\Carbon::parse($contrato->data_inicio)->format('d/m/Y') }}</td>
                <td>{{ $contrato->data_fim ? \Carbon\Carbon::parse($contrato->data_fim)->format('d/m/Y') : '' }}</td>
                <td>{{ ucfirst($contrato->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div style="padding: 20px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 5px; margin-top: 20px;">
        <p><strong>⚠️ Nenhum contrato encontrado</strong></p>
        <p>Cadastre contratos no sistema antes de exportar.</p>
    </div>
    @endif

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>

