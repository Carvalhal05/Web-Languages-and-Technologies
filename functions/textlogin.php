<?php
    session_start();
    include_once('../functions/register.php');
    
    if(isset($_POST['submit']) && !empty($_POST['email']) && !empty($_POST['password'])){
        
        $email = $_POST['email'];
        $password = $_POST['password'];

        $stmt = $db->prepare("SELECT id, username, name, password , is_freelancer, is_admin FROM Users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
        
            $_SESSION['user_id']= $user['id'];
            $_SESSION['email']= $email;
            $_SESSION['username']= $user['username'];
            $_SESSION['user_name']= $user['name'];
            $_SESSION['is_freelancer']= $user['is_freelancer'];
            $_SESSION['is_admin']= $user['is_admin'];
            header('Location: ../pages/home.php');
            exit();
        } else {
            $_SESSION['email'] = $email;
            $_SESSION['password'] = $password;
            header('Location: ../pages/login.php');
            exit;
        }
    }else{
        header('Location: ../pages/login.php'); 
        exit;
    }

?>