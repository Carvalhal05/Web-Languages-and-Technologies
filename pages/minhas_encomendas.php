<?php
    session_start();
    include_once('../functions/register.php');

    if (!isset($_SESSION['user_id']) || $_SESSION['is_freelancer'] != 1) {
        header("Location: ../pages/login.php");
        exit();
    }

    $freelancer_id = $_SESSION['user_id'];

    $stmt = $db->prepare("
        SELECT Orders.id AS order_id, Orders.order_date, Orders.status_id, Users.name AS name, Services.title AS service_title, Status.name AS status_name
        FROM Orders
        JOIN Users ON Orders.client_id = Users.id
        JOIN Services ON Orders.service_id = Services.id
        JOIN Status ON Orders.status_id = Status.id
        WHERE Services.freelancer_id = :freelancer_id
        ORDER BY Orders.order_date DESC
        ");
    $stmt->execute([':freelancer_id' => $freelancer_id]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC)

?>

<!DOCTYPE html>
    <html lang="pt">
        <head>
            <meta charset="UTF-8">
            <title>Minhas Encomendas</title>
            <link rel="stylesheet" href="../css/style.css">
        </head>
        <body>
            <a href="../pages/meus_servicos.php" class="voltar">&#8592;</a>

            <div class="box">
                <h2>Minhas Encomendas</h2>

                <?php if (empty($orders)): ?>
                    <p>Ainda não recebeste encomendas.</p>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <div class="encomenda">
                            <h3><?= htmlspecialchars($order['service_title']) ?></h3>
                            <p><b>Cliente:</b> <?= htmlspecialchars($order['name']) ?></p>
                            <p><b>Estado:</b> <?= htmlspecialchars($order['status_name']) ?></p>

                            <?php if ($order['status_id'] !== 3): ?>
                                <form action="../functions/atualizar_estado.php" method="POST">
                                    <input type="hidden" name="order_id" value=" <?= $order['order_id'] ?> ">
                                    <select name="status_id">
                                        <option value="1" <?= $order['status_id'] == 1 ? 'selected' : "" ?> >Pendente</option>
                                        <option value="3" <?= $order['status_id'] == 3 ? 'selected' : "" ?> >Concluído</option>
                                    </select>
                                    <button type="submit"> Atualizar</button>
                                </form>

                            <?php else: ?>
                                <span class="estado-concluido">✔ Entregue</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </body>
    </html>