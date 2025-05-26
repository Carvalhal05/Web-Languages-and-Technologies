<?php
    session_start();
    include_once('../functions/register.php');
    include_once('../functions/funcoes.php');

    if(!isset($_SESSION['user_id']) || $_SESSION['is_freelancer'] != 1){
        header("Location: pages/login.php");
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
            <link rel="icon" type="image/jpg" href="../images/logo.jpg">
            <link rel="stylesheet" href="../css/style.css">

        </head>

        <body>

            <a href="../pages/meus_servicos.php" class="voltar">&#8592;</a>

            <div class="box">
                <form action="../functions/processar_servico.php" method="POST" enctype="multipart/form-data">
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
                            <label class="labelStatic">Categoria</label>
                            <select name="category_id" required>
                                <option value="">Escolhe uma categoria</option>
                                <?php foreach ($categorias as $cat): ?>
                                    <option value="<?= $cat['id']?>"><?= htmlspecialchars($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="inputBox">
                            <input type="number" step="5" name="price" class="inputUser" placeholder=" " required>
                            <label class="labelInput">Preço (€)</label>
                        </div>

                        <div class="inputBox">
                            <input type="number" name="delivery_time" class="inputUser" placeholder=" " required>
                            <label class="labelInput">Prazo (dias)</label>
                        </div>

                        <div class="inputBox">
                            <label class="labelStatic">Imagem ou Vídeo</label>
                            <input type="file" name="media" accept="image/*,video/*">
                        </div>

                        <input type="submit" id="submit" class="buttonSubmit" value="Criar Serviço">
                    </fieldset>
                </form>

            </div>

        </body>
    </html>