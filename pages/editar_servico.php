<?php 
    session_start();
    include_once('../functions/register.php');

    if (!isset($_SESSION['user_id']) || $_SESSION['is_freelancer'] != 1) {
        header("Location: ../pages/login.php");
        exit();
    }

    if (!isset($_GET['id']) || empty($_GET['id'])) {
        header("Location: ../pages/meus_servicos.php");
        exit();
    }

    $id = $_GET['id'];

    $stmt = $db->prepare("SELECT * FROM Services WHERE id = :id AND freelancer_id = :freelancer_id");
    $stmt->execute([':id' => $id, ':freelancer_id' => $_SESSION['user_id']]);
    $servico = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$servico){
        header("Location: ../pages/meus_servicos.php");
        exit();
    }

    $stmt = $db->query("SELECT id, name FROM Categories");
    $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $mediaPath = $servico['media_path'];

    if($_SERVER['REQUEST_METHOD'] === 'POST'){

        if(isset($_FILES['media']) && $_FILES['media']['error'] === UPLOAD_ERR_OK){

            $media_directory = '../uploads/';
        
            $file_temp_path = $_FILES['media']['tmp_name'];
            $file_name = basename($_FILES['media']['name']);
            $name_unique = uniqid() . '_' . $file_name; 
            $new_path = $media_directory . $name_unique;

            if(move_uploaded_file($file_temp_path, $new_path)){
                if($mediaPath && file_exists($mediaPath)){
                    unlink($mediaPath);
                }
                $mediaPath = $$new_path;
            }
        }


        $stmt = $stmt = $db->prepare("UPDATE Services SET title = :title, description = :description, category_id = :category_id, price = :price, delivery_time = :delivery_time, media_path = :media_path
        WHERE id = :id AND freelancer_id = :freelancer_id");
        $stmt->execute([
            ':title' => $_POST['title'],
            ':description' => $_POST['description'],
            ':category_id' => $_POST['category_id'],
            ':price' => $_POST['price'],
            ':delivery_time' => $_POST['delivery_time'],
            ':media_path' => $mediaPath,
            ':id' => $id,
            ':freelancer_id' => $_SESSION['user_id']
        ]);
        header("Location: ../pages/meus_servicos.php");
        exit();
    }
?>

<!DOCTYPE html>
    <html lang="pt">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Editar Serviço</title>
            <link rel="icon" type="image/jpg" href="images/logo.jpg">
            <link rel="stylesheet" href="../css/style.css">
        </head>

        <body>
            <a href="../pages/meus_servicos.php" class="voltar">&#8592;</a>

            <div class="box">
                <form action="" method="POST" enctype="multipart/form-data">
                    <fieldset>
                        <legend><b>Editar Serviço</b></legend>

                        <div class="inputBox">
                            <input type="text" name="title" class="inputUser" required value="<?= htmlspecialchars($servico['title']) ?>">
                            <label class="labelInput">Título</label>
                        </div>

                        <div class="inputBox">
                            <textarea name="description" class="inputUser" required><?= htmlspecialchars($servico['description']) ?></textarea>
                            <label class="labelInput">Descrição do Serviço</label>
                        </div>

                        <div class="inputBox">
                            <label class="labelStatic">Categoria</label>
                            <select name="category_id" required>
                                <option value="">Escolhe uma categoria</option>
                                <?php foreach ($categorias as $cat): ?>
                                    <option value="<?= $cat['id']?>" <?= ($cat['id'] == $servico['category_id']) ? 'selected' : '' ?> ><?= htmlspecialchars($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="inputBox">
                            <input type="number" step="5" name="price" class="inputUser" required value="<?= htmlspecialchars($servico['price']) ?>">
                            <label class="labelInput">Preço (€)</label>
                        </div>

                        <div class="inputBox">
                            <input type="number" name="delivery_time" class="inputUser" required value="<?= htmlspecialchars($servico['delivery_time']) ?>">
                            <label class="labelInput">Prazo (dias)</label>
                        </div>

                        <div class="inputBox">
                            <label class="labelStatic">Nova Imagem ou Vídeo</label>
                            <input type="file" name="media" accept="image/*,video/*">
                        </div>

                        <input type="submit" id="submit" class="buttonSubmit" value="Atualizar Serviço">
                    </fieldset>
                </form>

            </div>

        </body>
    </html>