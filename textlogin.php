<?php
    session_start();
    //print_r($_REQUEST);
    if(isset($_POST['submit']) && !empty($_POST['email']) && !empty($_POST['password'])){
        //Acessa o sistema
        include_once('register.php');

        $email = $_POST['email'];
        $password = $_POST['password'];

        $stmt = $db->prepare("SELECT id, username, name, password , is_freelancer, is_admin FROM Users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
        //Acessa o sistema
            $_SESSION['user_id']= $user['id'];
            $_SESSION['email']= $email;
            $_SESSION['username']= $user['username'];
            $_SESSION['user_name']= $user['name'];

            $_SESSION['is_freelancer']= $user['is_freelancer'];
            $_SESSION['is_admin']= $user['is_admin'];
            header('Location: home.php');
        } else {
            $_SESSION['email'] = $email;
            $_SESSION['password'] = $password;
            header('Location: login.php');//Não acessa o sistema
            exit;
        }
    }else{
        header('Location: login.php'); //Não acessa o sistema
        exit;
    }

?>