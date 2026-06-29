<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciamento de Livros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">📚 Biblioteca Info</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('dashboard') }}">Início (Gráficos)</a>
                <a class="nav-link active" href="{{ route('livros.index') }}">Gerenciar Livros (CRUD)</a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline ms-3">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">Sair</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('sucesso'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('sucesso') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>📚 Acervo de Livros Cadastrados</h2>
            <div>
                
                <a href="{{ route('livros.create') }}" class="btn btn-primary">➕ Novo Livro</a>
            </div>
        </div>

        <div class="card p-3 mb-4 shadow-sm">
            <form action="{{ route('livros.index') }}" method="GET" class="row g-2">
                <div class="col-md-10">
                    <input type="text" name="busca" class="form-control" placeholder="Digite o título do livro para buscar..." value="{{ request('busca') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary w-100">Buscar</button>
                </div>
            </form>
        </div>

        <div class="card shadow-sm p-3">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Capa</th>
                        <th>Título</th>
                        <th>Editora</th>
                        <th>Ano</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($livros as $livro)
                    <tr>
                        <td>
                            @if($livro->capa)
                                <img src="{{ asset('storage/' . $livro->capa) }}" alt="Capa" class="img-thumbnail" style="width: 50px; height: 70px; object-fit: cover;">
                            @else
                                <span class="text-muted">Sem capa</span>
                            @endif
                        </td>
                        <td><strong>{{ $livro->titulo }}</strong></td>
                        <td>{{ $livro->editora->nome ?? 'Sem editora' }}</td>
                        <td>{{ $livro->ano }}</td>
                        <td class="text-center">
                            <a href="{{ route('livros.edit', $livro->id) }}" class="btn btn-sm btn-warning me-1">Editar</a>

                            <form action="{{ route('livros.destroy', $livro->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este livro?');" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted p-4">Nenhum livro encontrado no acervo.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>