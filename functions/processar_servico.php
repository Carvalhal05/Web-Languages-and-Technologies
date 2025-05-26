<?php
session_start();
include_once('../functions/register.php');

if(!isset($_SESSION['user_id']) || $_SESSION['is_freelancer'] != 1){
    header("Location: ../pahes/login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $media_directory = 'uploads/';
    
    $file_temp_path = $_FILES['media']['tmp_name'];
    $file_name = basename($_FILES['media']['name']);
    $name_unique = uniqid() . '_' . $file_name; 
    $path = $media_directory . $name_unique;


    $mediaPath = null;
    if(move_uploaded_file($file_temp_path, $path)){
        $mediaPath = $path;
    }


    $stmt = $db->prepare("INSERT INTO Services(title, description, category_id, price, delivery_time, freelancer_id, media_path) 
                        VALUES(:title, :description, :category_id, :price, :delivery_time, :freelancer_id, :media_path)");


    $stmt->execute([
        ':title' => $_POST['title'],
        ':description' => $_POST['description'],
        ':category_id' => $_POST['category_id'],
        ':price' => $_POST['price'],
        ':delivery_time' => $_POST['delivery_time'],
        ':freelancer_id' => $_SESSION['user_id'],
        ':media_path' => $mediaPath
    ]);

    header("Location: ../pages/meus_servicos.php");
    exit();

}
?>