<?php
    session_start();
    include_once('../functions/register.php');

    if (!isset($_SESSION['email'])) {
        header('Location: ../pages/login.php');
        exit();
    }


    $stmt = $db->prepare("SELECT username, name, email FROM Users WHERE email = :email");
    $stmt->execute([':email' => $_SESSION['email']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    $q = isset($_GET['q']) ? '?q=' . urlencode($_GET['q']) : '';
?>

<!DOCTYPE html>
    <html lang="pt">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link rel="icon" type="image/jpg" href="../logo.jpg">
            <title>Conta</title>
            <link rel="stylesheet" href="../css/style.css">
        </head>
        <body>
            <a href="../pages/home.php" class="voltar">&#8592;</a>
            <div class="box">
                <fieldset>
                    <legend><b>Perfil</b></legend>
                    <br>
                    <div class="inputBox">
                        <label for="username" class="labelInput">Username:</label>
                        <br>
                        <p><?= htmlspecialchars($user['username']) ?></p>
                    </div>
                    <br>
                    <br>
                    <div class="inputBox">
                        <label for="name" class="labelInput">Nome Completo:</label>
                        <br>
                        <p><?= htmlspecialchars($user['name']) ?></p>
                    </div>
                    <br>
                    <br>
                    <div class="inputBox">
                        <label for="email" class="labelInput">Email:</label>
                        <br>
                        <p><?= htmlspecialchars($user['email']) ?></p>
                    </div>
                    <form action="../pages/updatePerfil.php" class= "editar" method="get">
                        <input type="submit" class="buttonSubmit" value="Editar">
                    </form>
                </fieldset>
            </div>
        </body>
    </html>