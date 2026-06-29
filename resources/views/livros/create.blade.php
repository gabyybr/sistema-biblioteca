<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Livro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5" style="max-width: 600px;">

    <h2>📚 Cadastrar Novo Livro</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('livros.store') }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
        @csrf

        <div class="mb-3">
            <label class="form-label">Título do Livro:</label>
            <input type="text" name="titulo" class="form-control" value="{{ old('titulo') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Editora (Relacionamento 1:N):</label>
            <select name="editora_id" class="form-select">
                <option value="">Selecione uma editora...</option>
                @foreach($editoras as $editora)
                    <option value="{{ $editora->id }}">{{ $editora->nome }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Ano de Publicação:</label>
            <input type="number" name="ano" class="form-control" value="{{ old('ano') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Capa do Livro (Imagem):</label>
            <input type="file" name="capa" class="form-control">
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('livros.index') }}" class="btn btn-secondary">Voltar</a>
            <button type="submit" class="btn btn-success">Salvar Livro</button>
        </div>
    </form>

</body>
</html>