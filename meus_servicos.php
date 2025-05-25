<?php 
session_start();
include_once('register.php');
include_once('funções.php');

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
    <?php head_pages(); ?>
</head>
<body>

    <?php login(); ?>

    <main class="container_servicos">
        <h2>Meus Serviços</h2>

        <?php if(count($servicos) > 0): ?>
            <div class="lista_servicos">
                <?php foreach ($servicos as $servico): ?> 
                    <div class= "dados">
                        <h2><?= htmlspecialchars($servico['title']) ?> </h2>
                        <p><?= htmlspecialchars($servico['description'])?> </p>
                        <p>Preço: <?= $servico['price']?> €</p>
                        <p>Prazo de Entrega: <?= $servico['delivery_time']?> dias</p>

                        <div class="actions">
                            <a href="editar_servico.php?id=<?= $servico['id'] ?> ">Editar Serviço</a>
                            <a href="apagar_servico.php?id=<?= $servico['id'] ?> ">Apagar Serviço</a>
                        </div>
                    </div>
                <?php endforeach; ?>
        <?php else: ?>
            <p>Ainda não tens serviços! <a href="criar_servico.php">Cria um agora</a>!</p>
        <?php endif; ?>

    </main>
</body>
</html>
