<?php
    session_start();
    include_once('../functions/register.php');
    include_once('../functions/funcoes.php');
    $status = isset($_GET['status']) ? $_GET['status']: null;
    $status = ucfirst(strtolower($status));
    $client_id = $_SESSION['user_id'];

    if($status === 'Pendente'){
        $pedidos=pedidos_clientes($db,$client_id,1);
    }else if($status === 'Finalizado'){
        $pedidos=pedidos_clientes($db,$client_id,3);
    }else {
        $pedidos = pedidos_clientes($db,$client_id);
    }
?>

<!DOCTYPE html>
    <html lang="pt">
        <head>
            <meta charset="UTF-8">
            <title>Lista de Pedidos</title>
            <?php head_pages(); ?>
            <link rel="stylesheet" href="../css/pedidos_clientes.css"> 
        </head>
        <body>
            <?php login(); ?>
            <br>
            <h1>Todos os Pedidos</h1>
            <form method="GET" action="">
                <label for="status">Escolher Status:</label>
                <select name="status" id="status" onchange="this.form.submit()">
                    <option value="" <?php if ($status === null) echo 'selected'; ?>>Todos</option>
                    <option value="pendente" <?php if ($status === 'Pendente') echo 'selected'; ?>>Pendente</option>
                    <option value="finalizado" <?php if ($status === 'Finalizado') echo 'selected'; ?>>Finalizado</option>
                </select>
            </form>
            <?php foreach ($pedidos as $pedido): ?>
                <div class="pedido">
                    <p><strong>ID do Pedido:</strong> <?= htmlspecialchars($pedido['id']) ?></p>
                    <p><strong>Freeleancer:</strong> <?= htmlspecialchars($pedido['name']) ?></p>
                    <p><strong>Serviço:</strong> <?= htmlspecialchars($pedido['title']) ?></p>
                    <p><strong>Preço:</strong> <?= number_format($pedido['price'], 2, ',', '.') ?> €</p>
                    <p><strong>Status:</strong> <?= htmlspecialchars($pedido['status']) ?></p>
                    <?php if ($pedido['status'] === 'Finalizado'): ?>
                        <a href="review.php?order_id=<?= urlencode($pedido['id']) ?>">Fazer avaliação</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </body>
    </html>