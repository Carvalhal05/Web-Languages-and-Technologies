<?php
    session_start();
    include_once('functions/register.php');
    include_once('functions/funcoes.php');

    $user_id = $_SESSION['user_id'];
    $order_id = $_GET['order_id'] ?? null;

    $service_id = $service['service_id'];

    $stmt = $db->prepare("SELECT service_id FROM Orders WHERE id = :order_id AND client_id = :client_id");
    $stmt->execute([':order_id' => $order_id, ':client_id' => $user_id]);
    $service = $stmt->fetch(PDO::FETCH_ASSOC);

    $user_id = $_SESSION['user_id'];
    $service_id = $_GET['order_id'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $rating = $_POST['rating'];
        $review_text = trim($_POST['review_text']);
        if (salvar_avaliacao($db, $service_id, $user_id, $rating, $review_text)) {
            header('Location: pages/pedidos_clientes.php');
            exit;
        }
    }
?>

<!DOCTYPE html>
    <html lang="pt">
        <head>
            <meta charset="UTF-8">
            <title>Enviar Avaliação</title>
            <?php head_pages(); ?>
            <link rel="stylesheet" href="css/review.css"> 
        </head>
        <body>
            <h1>Enviar Avaliação para Pedido<?= htmlspecialchars($service_id) ?></h1>

            <form method="POST" action="">
                <label for="rating">Avaliação (1 a 5 estrelas):</label>
                <select name="rating" id="rating" required>
                    <option value="">Selecione</option>
                    <?php for ($i=1; $i<=5; $i++): ?>
                        <option value="<?= $i ?>"><?= $i ?> estrela(s)</option>
                    <?php endfor; ?>
                </select><br><br>

                <label for="review_text">Comentário (opcional):</label><br>
                <textarea name="review_text" id="review_text" rows="4" cols="50"></textarea><br><br>

                <button type="submit">Enviar Avaliação</button>
            </form>
        </body>
    </html>