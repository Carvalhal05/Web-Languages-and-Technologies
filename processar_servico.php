<?php
session_start();
include_once('register.php');

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Freelancer'){
    header("Location: login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $stmt = $db->prepare("INSERT INTO Services(title, description, category_id, price, delivery_time, freelancer_id) 
                        VALUES(:title, :description, :category_id, :price, :delivery_time, :freelancer_id)");


    $stmt->excute([
        ':title' => $_POST['title'],
        ':description' => $_POST['description'],
        ':category_id' => $_POST['category_id'],
        ':price' => $_POST['price'],
        ':delivery_time' => $_POST['delivery_time'],
        ':freelancer_id' => $_SESSION['user_id'],
    ]);

    header("Location: meus_servicos.php");
    exit();

}
?>