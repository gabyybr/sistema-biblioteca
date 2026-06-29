<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Livros</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; }
        h2 { text-align: center; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #777; padding: 8px; text-align: left; }
        th { background-color: #333; color: white; }
    </style>
</head>
<body>

    <h2>📚 RELATÓRIO COMPLETO DE LIVROS CADASTRADOS</h2>
    <p>Gerado em: {{ date('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Editora</th>
                <th>Ano de Publicação</th>
            </tr>
        </thead>
        <tbody>
            @foreach($livros as $livro)
            <tr>
                <td>{{ $livro->id }}</td>
                <td>{{ $livro->titulo }}</td>
                <td>{{ $livro->editora->nome }}</td>
                <td>{{ $livro->ano }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>