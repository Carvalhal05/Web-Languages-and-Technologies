<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Art Space</title>
    <link rel="stylesheet" href="style_home_page.css">
</head>
<body>
    <div class="topo">
        <h1>TESTE</h1>
        <?php if (isset($_SESSION['usuario_nome'])): ?>
            <span>Olá, <?= htmlspecialchars($_SESSION['usuario_nome']); ?>!</span>
            <a class="link" href="conta.php">Meus Dados</a>
            <a class="link" href="logout.php">Sair</a>
        <?php else: ?>
            <a class="link" href="cadastro.php">Cadastre-se</a>
            <a class="link" href="login.php">Login</a>
        <?php endif; ?>
    </div>
</body>
</html>