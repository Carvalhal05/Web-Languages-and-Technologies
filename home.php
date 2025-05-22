<?php
    session_start();
    include_once('resgister.php');
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Art Space</title>
    <link rel="stylesheet" href="style_home_page.css">
</head>
<body>
    <div class="topo">
        <h1>ArtSpace</h1>
        <?php if (isset($_SESSION['usuario_nome'])): ?>
            <span>Olá, <?= htmlspecialchars($_SESSION['usuario_nome']); ?>!</span>
            <a class="link" href="conta.php">Meus Dados</a>
            <a class="link" href="logout.php">Sair</a>
        <?php else: ?>
            <a class="link" href="cadastro.php">Cadastre-se</a>
            <a class="link" href="login.php">Login</a>
        <?php endif; ?>
    </div>

    <div class="conteudo">
        <h2>Bem-vindo à Art Space</h2>
        <p>Estás à procura de serviços criativos ou gostavas de propor os seus próprios? Este é o site correto para ti!</p>

        <?php if (isset($_SESSION['usuario_role']) && $_SESSION['usuario_role'] === 'Freelancer'): ?>
            <a href="criar_servico.php" class="botao">Propor Novo Serviço</a>
        <?php endif; ?>

        <nav class="barra">
            <ul>
                <li><a href="">Vídeo</a></li>
                <li><a href="">Fotografia</a></li>
                <li><a href="">Edição</a></li>
                <li><a href="">Pintura</a></li>
                <li><a href="">Evento</a></li>
                <li><a href="">Música</a></li>
            </ul>


        </nav>



    </div>
</body>
</html>