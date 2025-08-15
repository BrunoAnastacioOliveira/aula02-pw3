<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fale Conosco - Campeonato Paulista</title>
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>
<body>
 
<header>
    <h1>Fale Conosco</h1>
    <p>Envie sua mensagem sobre o Campeonato Paulista</p>
</header>
 
<nav>
    <a href="{{ url('/') }}">Início</a>
    <a href="{{ url('/formulario') }}">Formulário</a>
</nav>
 
<main>
    <div class="card">
        <form action="#" method="post">
            <input type="text" name="nome" placeholder="Seu nome" required>
            <input type="email" name="email" placeholder="Seu e-mail" required>
            <textarea name="mensagem" rows="4" placeholder="Sua mensagem" required></textarea>
            <button type="submit">Enviar</button>
        </form>
    </div>
</main>
 
<footer>
    <p>&copy; 2025 Campeonato Paulista - Todos os direitos reservados</p>
</footer>
 
</body>
</html>
 