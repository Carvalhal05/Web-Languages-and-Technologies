<?PHP
    if(isset($_POST['submit']))
    {
        include_once('../functions/register.php');

        $username = $_POST['username'];
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $password = $_POST['password']; 

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $db->prepare("INSERT INTO Users (username, name, email, password) VALUES (:username, :name, :email, :password)");
        $stmt->execute([
        ':username' => $username,
        ':name' => $nome,
        ':email' => $email,
        ':password' => $hashed_password,
        ]);
        header("Location: ../pages/login.php");
        exit();
    }

?>
<!DOCTYPE html>

    <html lang="pt">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Criar Conta</title>
            <link rel="icon" type="image/jpg" href="../images/logo.jpg">
            <link rel="stylesheet" href="../css/style.css">
        </head>
        <body>
            <a href="../index.php" class="voltar">&#8592;</a>
            <div class="box">
                <form action="../pages/cadastro.php" method="POST">
                    <fieldset>
                        <legend><b>Criar Conta</b></legend>
                        <br>
                        <br>
                        <div class="inputBox">
                            <input type="text" name="username" id="username" class="inputUser" required>
                            <label for="username" class="labelInput">Username</label>
                        </div>
                        <br>
                        <br>
                        <div class="inputBox">
                            <input type="text" name="nome" id="name" class="inputUser" required>
                            <label for="nome" class="labelInput">Nome Completo</label>
                        </div>
                        <br>
                        <br>
                        <div class="inputBox">
                            <input type="text" name="email" id="email" class="inputUser" required>
                            <label for="email" class="labelInput">Email</label>
                        </div>
                        <br>
                        <br>
                        <div class="inputBox">
                            <input type="password" name="password" id="password" class="inputUser" required>
                            <label for="password" class="labelInput">Password</label>
                        </div>
                        <br>
                        <br>
                        <input type="submit" name="submit" id="submit" class="buttonSubmit" value="Enviar">
                    </fieldset>
                </form>
            </div>
            
        </body>
    </html>