<?php 
    session_start();
    include_once('../functions/register.php');

    if(!isset($_SESSION['user_id'])) {
        header("Location: ../pages/login.php");
        exit();
    }

    $userId = $_SESSION['user_id'];
    $stmt = $db->prepare("UPDATE Users SET is_freelancer = 1 WHERE id = :id");
    $stmt->execute([':id => $userId']);

    $_SESSION['is_freelancer'] = 1;

    header("Location: ../pages/meus_servicos.php");
    exit();
?>