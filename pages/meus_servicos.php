<?php 
    session_start();
    include_once('../functions/register.php');
    include_once('../functions/funcoes.php');

    if (!isset($_SESSION['user_id']) || $_SESSION['is_freelancer'] != 1) {
        header("Location: ../pages/login.php");
        exit();
    }

    $stmt = $db->prepare("
            SELECT Services.*, Categories.name AS category_name
            FROM Services
            JOIN Categories ON Services.category_id = Categories.id
            WHERE freelancer_id = :id
        ");
    $stmt->execute([':id' => $_SESSION['user_id']]);
    $servicos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
    <html lang="pt">
        <head>
            <?php head_pages(); ?>
        </head>
        <body>
            <?php header_freelancer(); ?>
            <br>
            <main class="container_servicos">
                <h2>Meus Serviços</h2>
                <?php if(count($servicos) > 0): ?>
                    <div class="lista_servicos">
                        <?php foreach ($servicos as $servico): ?> 
                            <article class= "product">
                                <p><strong>Título: </strong><?= htmlspecialchars($servico['title']) ?> </p>
                                <p><strong>Descrição: </strong><?= htmlspecialchars($servico['description'])?> </p>
                                <p><strong>Preço: </strong><?= number_format($servico['price'],2, ',','.')?> €</p>
                                <p><strong>Categoria: </strong> <?= htmlspecialchars($servico['category_name']) ?></p>
                                <p><strong>Prazo Limite: </strong><?= htmlspecialchars($servico['delivery_time'])?> dias</p>

                                <div style="actions">
                                    <a class="buttonSubmit" href="../pages/editar_servico.php?id=<?= $servico['id'] ?> "><i class="fas fa-edit"></i></a>
                                    <a class="buttonSubmit" href="../functions/apagar_servico.php?id=<?= $servico['id'] ?> "><i class="fas fa-trash-alt"></i></a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p>Ainda não tens serviços! <a href="../pages/criar_servico.php">Cria um agora</a>!</p>
                <?php endif; ?>
            </main>
        </body>
    </html>
