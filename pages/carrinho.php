<?php
    session_start();
    include_once('../functions/register.php');
    include_once('../functions/funcoes.php');
    include_once('../functions/administrar_carrinho.php');
    $user_id = $_SESSION['user_id'];
    $stmt = $db->prepare("
            SELECT Services.title AS title,Services.price AS price,Users.name AS freelancer_name
            FROM Cart
            LEFT JOIN Services ON Cart.service_id = Services.id
            LEFT JOIN Users ON Services.freelancer_id = Users.id
            WHERE Cart.user_id = ?
        ");
    $stmt->execute([$user_id]);
    $items = $stmt->fetchAll();
    $valores = obterItensCarrinho($db, $user_id);
    $total = 0;
    foreach ($valores as $valor) {
        $total += $valor['price'];
    }
?>

<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <?php head_pages(); ?>
        <link rel="stylesheet" href="../css/carrinho.css">
    </head>
    <body>
        <?php login(); ?> 
        <div class="carrinho">
            <div class="esquerda">
                <h1>Shopping Cart</h1>
                <div class="listadocarrinho">
                    <div class="itemdentrodocarrinho">
                        <?php for ($i = 0; $i < count($items); $i++): ?>
                            <div class="itemdentrodocarrinho">
                                <p>Titulo: <?= htmlspecialchars($items[$i]['title']) ?></p>
                                <p>Preço: <?= number_format($items[$i]['price'], 2, ',', '.') ?> €</p>
                                <p>Freeleancer: <?= htmlspecialchars($items[$i]['freelancer_name']) ?></p>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
            <div class="direita">
                <p>Total: <?= number_format($total, 2, ',', '.') ?> €</p>
                <div class="btn">
                    <form method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
                        <?php if ($total > 0): ?>
                            <button type="submit" name="action" value="pagamento">Pagamento</button>
                        <?php endif; ?>
                        <button type="submit" name="action" value="deletar">Deletar</button>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>