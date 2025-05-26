<?php 
    session_start();
    include_once('../functions/register.php');

    if (!isset($_SESSION['user_id']) || $_SESSION['is_freelancer'] != 1) {
        header("Location: ../pages/login.php");
        exit();
    }

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $order_id = $_POST['order_id'];
        $new_status = $_POST['status_id'];

        if(!$order_id || !$new_status){
            header("Location: ../pages/minhas_encomendas.php");
            exit();
        }

        $stmt = $db->prepare(
            "SELECT Services.id
            FROM Orders
            JOIN Services ON Orders.service_id = Services.id
            WHERE Orders.id = :order_id AND Services.freelancer_id = :freelancer_id"
        );

        $stmt->execute([':order_id' => $order_id, ':freelancer_id' => $_SESSION['user_id']]);
        $valid = $stmt->fetch();

        if(!$valid){
            header("Location: ../pages/minhas_encomendas.php");
            exit();
        }

        $stmt = $db->prepare("UPDATE Orders SET status_id = :status_id WHERE id = :order_id");
        $stmt->execute([':status_id' => $new_status, ':order_id' => $order_id]);

        header("Location: ../pages/minhas_encomendas.php");
        exit();
    }

?>
