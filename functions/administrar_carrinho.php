<?php
    session_start();
    include_once('../functions/register.php');

    if (!isset($_SESSION['user_id'])) {
        header("Location:../pages/login.php");
        exit;
    }

    $user_id = $_SESSION['user_id'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        if (isset($_POST['action'])) {
            $action = $_POST['action'];

            switch ($action) {
                case 'adicionar':
                    if (isset($_POST['service_id']) && ctype_digit($_POST['service_id'])) {
                        $service_id = intval($_POST['service_id']);
                        $stmt = $db->prepare("SELECT id FROM Cart WHERE user_id = ? AND service_id = ?");
                        $stmt->execute([$user_id, $service_id]);
                        $exists = $stmt->fetch();

                        if (!$exists) {
                            $stmt = $db->prepare("INSERT INTO Cart (user_id, service_id) VALUES (?, ?)");
                            $stmt->execute([$user_id, $service_id]);
                        }
                    }
                    header("Location:../pages/home.php");
                    exit;

                case 'pagamento':
                    $stmt = $db->prepare("SELECT service_id FROM Cart WHERE user_id = ?");
                    $stmt->execute([$user_id]);
                    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    $status_id = 1; // Status pendente

                    foreach ($items as $item) {
                        $stmt = $db->prepare("INSERT INTO Orders (client_id, service_id, status_id) VALUES (?, ?, ?)");
                        $stmt->execute([$user_id, $item['service_id'], $status_id]);
                    }

                    $stmt = $db->prepare("DELETE FROM Cart WHERE user_id = ?");
                    $stmt->execute([$user_id]);

                    header("Location: ../pages/pagamento.php");
                    exit;

                case 'deletar':
                    $stmt = $db->prepare("DELETE FROM Cart WHERE user_id = ?");
                    $stmt->execute([$user_id]);

                    header("Location:../pages/home.php");
                    exit;
            }
        }
    }

    function obterItensCarrinho(PDO $db, int $user_id): array {
        $stmt = $db->prepare("
            SELECT Services.title AS title,
            Services.price AS price,
            Users.name AS freelancer_name
            FROM Cart
            LEFT JOIN Services ON Cart.service_id = Services.id
            LEFT JOIN Users ON Services.freelancer_id = Users.id
            WHERE Cart.user_id = ?
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

?>