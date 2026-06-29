<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Livro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5" style="max-width: 600px;">

    <h2>✏️ Editar Livro</h2>

    @if ($errors->any())
        <div class="alert alert-danger p-2">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('livros.update', $livro->id) }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
        @csrf
        @method('PUT') <div class="mb-3">
            <label class="form-label">Título do Livro:</label>
            <input type="text" name="titulo" class="form-control" value="{{ $livro->titulo }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Ano de Publicação:</label>
            <input type="number" name="ano" class="form-control" value="{{ $livro->ano }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Editora (Relacionamento 1:N):</label>
            <select name="editora_id" class="form-select" required>
                @foreach($editoras as $editora)
                    <option value="{{ $editora->id }}" {{ $livro->editora_id == $editora->id ? 'selected' : '' }}>
                        {{ $editora->nome }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Substituir Capa (Opcional):</label>
            <input type="file" name="capa" class="form-control">
            @if($livro->capa)
                <div class="mt-2">
                    <small class="text-muted">Capa atual:</small><br>
                    <img src="{{ asset('storage/' . $livro->capa) }}" style="width: 50px;" class="img-thumbnail">
                </div>
            @endif
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('livros.index') }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-success">Salvar Alterações</button>
        </div>
    </form>

</body>
</html>