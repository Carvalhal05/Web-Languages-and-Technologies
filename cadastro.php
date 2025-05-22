<?PHP
    if(isset($_POST['submit']))
    {
        include_once('register.php');

        $username = trim($_POST['username']);
        $nome = trim($_POST['nome']);
        $email = trim($_POST['email']);
        $password = $_POST['password']; 
        $role = trim($_POST['role']);

        $valid_roles = ['Client', 'Freelancer', 'Admin'];
        if (!in_array($role, $valid_roles)) {
            die("Role inválido.");
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $db->prepare("INSERT INTO Users (username, name, email, password, role) VALUES (:username, :name, :email, :password, :role)");
        $stmt->execute([
        ':username' => $username,
        ':name' => $nome,
        ':email' => $email,
        ':password' => $hashed_password,
        ':role' => $role
        ]);
        header("Location: index.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Conta</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="index.php" class="voltar">&#8592;</a>
    <div class="box">
        <form action="cadastro.php" method="POST">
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
                <p>Role:</p>
                <input type="radio" name="role" id="Client/Freelancer" value="Client/Freelancer" required>
                <label for="Client/Freelancer">Client/Freelancer</label>
                <br>
                <input type="radio" name="role" id="Admin" value="Admin" required>
                <label for="Admin">Admin</label>
                <br>
                <br>
                <input type="submit" name="submit" id="submit" value="Enviar">
            </fieldset>
        </form>
    </div>
    
</body>
</html>