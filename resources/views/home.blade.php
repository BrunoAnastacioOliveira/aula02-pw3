<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campeonato Paulista 2025</title>
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>
<body>
 
<header>
    <img src="{{ asset('assets/css/img/paulistao.png') }}" alt="Banner Campeonato Paulista">
    <h1>Campeonato Paulista 2025</h1>
    <p>Todas as informações, jogos e resultados</p>
</header>
 
<nav>
    <a href="{{ url('/') }}">Início</a>
    <a href="{{ url('/formulario') }}">Formulário</a>
</nav>
 
<main>
    <div class="card">
        <h2>Última Rodada</h2>
        <p>O Campeonato Paulista está pegando fogo! Confira os resultados mais recentes.</p>
        <img src="{{ asset('assets/css/img/jogo.webp') }}" alt="Jogo no estádio" class="img-card">
    </div>
 
    <div class="card">
        <h2>Tabela de Classificação</h2>
        <table>
            <tr>
                <th>Posição</th>
                <th>Time</th>
                <th>Pontos</th>
            </tr>
            <tr>
                <td>1</td>
                <td>Palmeiras</td>
                <td>25</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Corinthians</td>
                <td>22</td>
            </tr>
            <tr>
                <td>3</td>
                <td>São Paulo</td>
                <td>20</td>
            </tr>
            <tr>
                <td>4</td>
                <td>Santos</td>
                <td>18</td>
            </tr>
        </table>
    </div>
</main>
 
<footer>
    <p>2025 Campeonato Paulista - Todos os direitos reservados</p>
</footer>
 
</body>
</html>
 