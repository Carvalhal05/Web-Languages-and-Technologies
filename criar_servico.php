<?php

session_start();
include_once('register.php');

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Freelancer'){
    header("Location: login.php");
    exit();
}

$stmt = $db->query("SELECT id, name FROM Categories");
$categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Criar Serviço</title>
        <link rel="icon" type="image/jpg" href="logo.jpg">
        <link rel="stylesheet" href="style.css">
    </head>

    <body>
        <a href="freelancer_servicos.php" class="voltar">Voltar aos meus serviços</a>

        <div class="box">
            <form action="processar_servico.php" method="POST" enctype="multipart/form-data">
                <fieldset>
                    <legend><b>Novo Serviço</b></legend>

                    <div class="inputBox">
                        <input type="text" name="title" class="inputUser" required>
                        <label class="labelInput">Título</label>
                    </div>

                    <div class="inputBox">
                        <textarea name="description" class="inputUser" required></textarea>
                        <label class="labelInput">Descrição do Serviço</label>
                    </div>

                    <div class="inputBox">
                        <label class="labelInput">Categoria</label>
                        <select name="category_id" required>
                            <option value="">Escolhe uma categoria</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?= $cat['id']?>"><?= htmlspecialchars($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="inputBox">
                        <input type="number" step="0.01" name="price" class="inputUser" required>
                        <label class="labelInput">Preço (€)</label>
                    </div>

                    <div class="inputBox">
                        <input type="number" name="delivery_time" class="inputUser" required>
                        <label class="labelInput">Prazo (dias)</label>
                    </div>

                    <input type="submit" id="submit" value="Criar Serviço">
                </fieldset>
            </form>

        </div>

    </body>
</html>