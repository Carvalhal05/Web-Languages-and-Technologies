<?php
    session_start();
    include_once('register.php');
    include_once('funções.php');

    //Seleciona os dados:
    $stmt = $db->query("
        SELECT Services.*, Categories.name AS category_name, Users.username AS freelancer_name
        FROM Services
        JOIN Categories ON Services.category_id = Categories.id
        JOIN Users ON Services.freelancer_id = Users.id
    ");
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <?php head_pages(); ?>
</head>
<body>
    <?php login(); ?>
    <div class="conteudo">
        <nav class="barra">
            <ul>
                <li><a href="">Fotografia e Vídeo</a></li>
                <li><a href="">Edição</a></li>
                <li><a href="">Pintura</a></li>
                <li><a href="">Evento</a></li>
                <li><a href="">Música</a></li>
            </ul>
        </nav>
    </div>
    <div class="servicos">
        <h2>Serviços Disponíveis</h2>
        <?php foreach ($services as $service): ?>
            <div class="servico"
                <h3><?= htmlspecialchars($service['title']) ?></h3>
                <p><?= htmlspecialchars($service['description']) ?></p>
                <p><strong>Categoria:</strong> <?= htmlspecialchars($service['category_name']) ?></p>
                <p><strong>Freelancer:</strong> <?= htmlspecialchars($service['freelancer_name']) ?></p>
                <p><strong>Preço:</strong> €<?= number_format($service['price'], 2, ',', '.') ?></p>
                <p><strong>Entrega:</strong> <?= $service['delivery_time'] ?> dias</p>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>