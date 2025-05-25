<?php 
session_start();
include_once('register.php');

if (!isset($_SESSION['user_id']) || $_SESSION['is_freelancer'] != 1) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])){
    $stmt = $db->prepare("DELETE FROM Services WHERE id = :id AND freelancer_id = :freelancer_id");
    $stmt->execute([':id' => $_GET['id'], ':freelancer_id' => $_SESSION['user_id']]);
}

header("Location: meus_servicos.php");
exit();
?>