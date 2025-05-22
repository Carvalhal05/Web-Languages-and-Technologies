<?php
    session_start();
    //print_r($_REQUEST);
    if(isset($_POST['submit']) && !empty($_POST['email']) && !empty($_POST['password'])){
        //Acessa o sistema
        include_once('register.php');

        $email = $_POST['email'];
        $password = $_POST['password'];

        $sql = "SELECT * FROM Users WHERE email = :email AND password = :password";
        $sql_username = "SELECT username FROM Users WHERE email = :email AND password = :password";
        $stmt = $db->prepare($sql);
        $stmt->execute([
        ':email' => $email,
        ':password' => $password
        ]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $_SESSION['usuario_nome'] = $email;
        if ($result) {
        //Acessa o sistema
            $_SESSION['email'] = $email;
            //$_SESSION['password'] = $password;
        } else {
            $_SESSION['email'] = $email;
            $_SESSION['password'] = $password;
            header('Location: index.php');//Não acessa o sistema
            exit;
        }
    }else{
        header('Location: login.php'); //Não acessa o sistema
        exit;
    }

?>