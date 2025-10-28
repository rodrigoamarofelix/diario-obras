<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exportação - Usuários</title>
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
    <h1>Relatório de Usuários</h1>
    <p><strong>Data Exportação:</strong> {{ $dataExportacao->format('d/m/Y H:i') }}</p>

    @if($usuarios && $usuarios->count() > 0)
    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Email</th>
                <th>Função</th>
                <th>Lotacao</th>
                <th>Criado em</th>
            </tr>
        </thead>
        <tbody>
            @foreach($usuarios as $usuario)
            <tr>
                <td>{{ $usuario->name }}</td>
                <td>{{ $usuario->email }}</td>
                <td>{{ $usuario->role ?? 'N/A' }}</td>
                <td>{{ $usuario->lotacao ? $usuario->lotacao->nome : 'N/A' }}</td>
                <td>{{ $usuario->created_at ? \Carbon\Carbon::parse($usuario->created_at)->format('d/m/Y H:i') : '' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div style="padding: 20px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 5px; margin-top: 20px;">
        <p><strong>⚠️ Nenhum usuário encontrado</strong></p>
        <p>Cadastre usuários no sistema antes de exportar.</p>
    </div>
    @endif

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>


