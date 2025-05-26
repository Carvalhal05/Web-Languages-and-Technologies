<?php
    session_start();
    include_once('../functions/register.php');
    include_once('../functions/funcao_admin.php');
    include_once('../functions/funcoes.php');
    $users = mostrar_user($db);
    $categorias = obter_categorias($db);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id'];
        $username = $_POST['username'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $is_freelancer = $_POST['is_freelancer'];
        $is_admin = $_POST['is_admin'];

        atualizar_user($db, $id, $username, $name, $email, $is_freelancer, $is_admin);

        if (isset($_POST['nova_categoria'])) {
            adicionar_categoria($db, trim($_POST['nova_categoria']));
        } 
        if (isset($_POST['remover_categoria'])) {
            deletar_categoria($db, trim($_POST['remover_categoria']));
        }
        $categorias = obter_categorias($db);
        header('Location:../pages/admin.php');
        exit();
    }
    
?>

<!DOCTYPE html>
    <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Document</title>
            <?php head_pages();?>
            <link rel="stylesheet" href="../css/admin.css"> 
        </head>
        <body>
            <?php login();?>
            <br>
            <?php foreach($users as $user): ?>
                <form action="../pages/admin.php" method="post" class="Users">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']) ?>">

                    <p><strong>Username:</strong>
                        <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>">
                    </p>
                    <p><strong>Nome:</strong>
                        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>">
                    </p>
                    <p><strong>Email:</strong>
                        <input type="text" name="email" value="<?= htmlspecialchars($user['email']) ?>">
                    </p>

                    <p><strong>Freelancer:</strong>
                        <select name="is_freelancer">
                            <option value="0" <?= $user['is_freelancer'] == 0 ? 'selected' : '' ?>>Não</option>
                            <option value="1" <?= $user['is_freelancer'] == 1 ? 'selected' : '' ?>>Sim</option>
                        </select>
                    </p>

                    <p><strong>Admin:</strong>
                        <select name="is_admin">
                            <option value="0" <?= $user['is_admin'] == 0 ? 'selected' : '' ?>>Não</option>
                            <option value="1" <?= $user['is_admin'] == 1 ? 'selected' : '' ?>>Sim</option>
                        </select>
                    </p>

                    <button type="submit">Guardar Alterações</button>
                </form>
                <hr>
            <?php endforeach; ?>
            <form method="POST">
                    <label>Adicionar Categoria:</label>
                        <input type="text" name="nova_categoria" required>
                        <button type="submit">Adicionar</button>
                </form>

            <form method="POST">
                <label for="remover_categoria">Remover Categoria:</label>
                <select name="remover_categoria" id="remover_categoria" required>
                    <option value="">Escolha uma categoria</option>
                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?= htmlspecialchars($categoria['name']) ?>"><?= htmlspecialchars($categoria['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" name="remover_categoria_btn">Remover</button>
            </form>

        </body>
    </html>