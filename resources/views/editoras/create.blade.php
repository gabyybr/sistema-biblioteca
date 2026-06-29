<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Editora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5" style="max-width: 500px;">

    <h2>🏢 Nova Editora</h2>

    @if ($errors->any())
        <div class="alert alert-danger p-2">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('editoras.store') }}" method="POST" class="card p-4 shadow-sm">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nome da Editora:</label>
            <input type="text" name="nome" class="form-control" required placeholder="Ex: Editora Arqueiro">
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Voltar ao Painel</a>
            <button type="submit" class="btn btn-primary">Salvar Editora</button>
        </div>
    </form>

</body>
</html>