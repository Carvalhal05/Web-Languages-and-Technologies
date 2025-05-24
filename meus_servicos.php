<?php 
session_start();
include_once('register.php');

if (!isset($_SESSION['user_id']) || $_SESSION['is_freelancer'] != 1) {
    header("Location: login.php");
    exit();
}

$stmt = $db->prepare("SELECT * FROM Services WHERE freelancer_id = :id");
$stmt->execute([':id' => $_SESSION['user_id']]);
$servicos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Meus Serviços</title>
    <link rel="stylesheet" href="style_home_page.css"> 
</head>
<body>
    <div class="header">
        <h1>Área do Freelancer</h1>
    </div>

    <div class="sidebar">
        <a href="home.php">Home</a>
        <a href="meus_servicos.php">Meus Serviços</a>
        <a href="criar_servico.php">Novo Serviço</a>
        <a href="conta.php">Perfil</a>
        <a href="logout.php">Sair</a>
    </div>

    <div class="content">
        <h2>Meus Serviços</h2>

        <?php if(count($servicos) > 0): ?>
            <?php foreach ($servicos as $servico): ?> 
                <div class= "dados">
                    <h2><?= htmlspecialchars($servico['title']) ?></h2>
                    <p><?= htmlspecialchars($servico['description'])?></p>
                    <p>Preço: <?= $servico['price']?> €</p>
                    <p>Prazo de Entrega: <?= $servico['delivery_time']?> dias</p>

                    <div class="actions">
                        <a href="editar_servico.php?id=<?= $servico['id'] ?>">Editar Serviço</a>
                        <a href="apagar_servico.php?id=<?= $servico['id'] ?>">Apagar Serviço</a>
                        <a href="conclusao_servico.php?id=<?= $servico['id'] ?>">Marcar Serviço Concluído</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Ainda não tens serviços! <a href="criar_servico.php">Cria um agora</a>!</p>
        <?php endif; ?>

    </div>
</body>
</html>
