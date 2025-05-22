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
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="index.php" class="voltar">Voltar</a>
    <div class="box">
        <form action="cadastro.php" method="POST">
            <fieldset>
                <legend><b>Cadastro de clientes</b></legend>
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
                <input type="radio" name="role" id="Client" value="Client" required>
                <label for="Client">Client</label>
                <br>
                <input type="radio" name="role" id="Freelancer" value="Freelancer" required>
                <label for="Freelancer">Freelancer</label>
                <br>
                <input type="radio" name="role" id="Admin" value="Admin" required>
                <label for="Admin">Admin</label>
                <br>
                <br>
                <input type="submit" name="submit" id="submit">
            </fieldset>
        </form>
    </div>
    
</body>
</html>