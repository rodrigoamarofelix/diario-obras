<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exportação - Auditoria</title>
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
    <h1>Relatório de Auditoria</h1>
    <p><strong>Data Exportação:</strong> {{ $dataExportacao->format('d/m/Y H:i') }}</p>

    @if($auditorias && $auditorias->count() > 0)
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuário</th>
                <th>Modelo</th>
                <th>Ação</th>
                <th>Descrição</th>
                <th>Data</th>
            </tr>
        </thead>
        <tbody>
            @foreach($auditorias as $auditoria)
            <tr>
                <td>{{ $auditoria->id }}</td>
                <td>{{ $auditoria->usuario ? $auditoria->usuario->name : 'Sistema' }}</td>
                <td>{{ $auditoria->modelo ?? 'N/A' }}</td>
                <td>{{ ucfirst($auditoria->acao ?? '') }}</td>
                <td>{{ $auditoria->observacoes ?? '' }}</td>
                <td>{{ $auditoria->created_at ? \Carbon\Carbon::parse($auditoria->created_at)->format('d/m/Y H:i') : '' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div style="padding: 20px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 5px; margin-top: 20px;">
        <p><strong>⚠️ Nenhum registro de auditoria encontrado</strong></p>
        <p>Não há atividades registradas para o período selecionado.</p>
    </div>
    @endif

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>

