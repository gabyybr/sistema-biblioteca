<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard do Sistema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">📚 Biblioteca Info</a>
            <div class="navbar-nav">
                <a class="nav-link active" href="{{ route('dashboard') }}">Início (Gráficos)</a>
                <a class="nav-link" href="{{ route('livros.index') }}">Gerenciar Livros (CRUD)</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row mb-4">
            <div class="col">
                <div class="card p-3 shadow-sm bg-white">
                    <h2 class="text-center">Painel de Indicadores Estatísticos</h2>
                    <p class="text-muted text-center">Dados em tempo real extraídos via Eloquent ORM</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card p-3 shadow-sm">
                    <h5 class="card-title text-center">Livros por Editora (Formato Barras)</h5>
                    <canvas id="graficoBarras" height="150"></canvas>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card p-3 shadow-sm">
                    <h5 class="card-title text-center">Distribuição de Acervo (Formato Pizza)</h5>
                    <canvas id="graficoPizza" height="150"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Dados vindos do banco de dados em PHP convertidos para JavaScript
        const nomesEditoras = {!! json_encode($editoras->pluck('nome')) !!};
        const totalLivros = {!! json_encode($editoras->pluck('livros_count')) !!};

        // 1. Configuração do Gráfico de Barras
        new Chart(document.getElementById('graficoBarras'), {
            type: 'bar',
            data: {
                labels: nomesEditoras,
                datasets: [{
                    label: 'Quantidade de Livros',
                    data: totalLivros,
                    backgroundColor: '#0d6efd',
                    borderWidth: 1
                }]
            }
        });

        // 2. Configuração do Gráfico de Pizza (Doughnut)
        new Chart(document.getElementById('graficoPizza'), {
            type: 'doughnut',
            data: {
                labels: nomesEditoras,
                datasets: [{
                    data: totalLivros,
                    backgroundColor: ['#ffc107', '#dc3545', '#198754', '#0dcaf0', '#6f42c1']
                }]
            }
        });
    </script>
</body>
</html>