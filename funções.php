<?php
    function head_pages(){
?>

        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" type="image/jpg" href="logo.jpg">
        <title>Art Space</title>
        <link rel="stylesheet" href="style_home_page.css">
<?php
    }
?>

<?php 
    function login(){
?>
        <div class="topo">
        <h1>ArtSpace</h1>
        <?php if (isset($_SESSION['user_name'])): ?>
            <span>Olá, <?= htmlspecialchars($_SESSION['user_name']); ?>!</span>
            <a class="link" href="conta.php">Meus Dados</a>

            <?php if (isset($_SESSION['is_freelancer']) && $_SESSION['is_freelancer'] == 1): ?>
                <a class="link" href="meus_servicos.php"> Meus Serviços</a>
            <?php else: ?>
                <a class="link" href="tornar_freelancer.php"> Torna-te Freelancer</a>
            <?php endif; ?>

            <a class="link" href="logout.php">Sair</a>

        <?php else: ?>
            <a class="link" href="cadastro.php">Cadastre-se</a>
            <a class="link" href="login.php">Login</a>
        <?php endif; ?>
    </div>
<?php
    }
?>