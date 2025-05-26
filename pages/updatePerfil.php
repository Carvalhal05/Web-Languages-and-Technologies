<?PHP
    session_start();
    include_once('../functions/register.php');

    if (!isset($_SESSION['user_id'])) {
        header("Location: ../pages/login.php");
        exit();
    }

    $userId = $_SESSION['user_id'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $fields = [];
        $params = [':id' => $userId];

        if (!empty(trim($_POST['username']))) {
            $fields[] = 'username = :username';
            $params[':username'] = trim($_POST['username']);
        }

        if (!empty(trim($_POST['nome']))) {
            $fields[] = 'name = :name';
            $params[':name'] = trim($_POST['nome']);
        }

        if (!empty(trim($_POST['email']))) {
            $fields[] = 'email = :email';
            $params[':email'] = trim($_POST['email']);
            $_SESSION['email'] = trim($_POST['email']); // atualiza sessão
        }

        if (!empty($_POST['password'])) {
            $fields[] = 'password = :password';
            $params[':password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
        }

        if (!empty($fields)) {
            $sql = "UPDATE Users SET " . implode(', ', $fields) . " WHERE id = :id";
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
        }

        header("Location: ../pages/conta.php");
        exit();
    }
    $stmt = $db->prepare("SELECT username, name, email FROM Users WHERE id = :id");
    $stmt->execute([':id' => $_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
    <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link rel="icon" type="image/jpg" href="../logo.jpg">
            <title>Editar Perfil</title>
            <link rel="stylesheet" href="../css/style.css">
        </head>
        <body>
            <a href= "../pages/conta.php" class="voltar">&#8592;</a>
            <div class="box">
                <form action="../pages/updatePerfil.php" method="POST">
                    <fieldset>
                        <legend><b>Editar Perfil</b></legend>
                        <br>
                        <br>
                        <div class="inputBox">
                            <input type="text" name="username" id="username" class="inputUser" >
                            <label for="username" class="labelInput">Username</label>
                        </div>
                        <br>
                        <br>
                        <div class="inputBox">
                            <input type="text" name="nome" id="name" class="inputUser" >
                            <label for="nome" class="labelInput">Nome Completo</label>
                        </div>
                        <br>
                        <br>
                        <div class="inputBox">
                            <input type="text" name="email" id="email" class="inputUser" >
                            <label for="email" class="labelInput">Email</label>
                        </div>
                        <br>
                        <br>
                        <div class="inputBox">
                            <input type="password" name="password" id="password" class="inputUser" >
                            <label for="password" class="labelInput">Password</label>
                        </div>
                        <br>
                        <input type="submit" name="submit" id="submit" class="buttonSubmit" value="Guardar">
                    </fieldset>
                </form>
            </div>
        </body>
    </html>