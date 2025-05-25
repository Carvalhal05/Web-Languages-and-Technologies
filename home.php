<?php
    session_start();
    include_once('register.php');
    include_once('funções.php');

    $services = filtrar_categorias_preco_rating('', null, null, null);

?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <?php head_pages(); ?>
</head>
<body>
    <?php login(); ?>

    <div class="conteudo">
        <nav class="barra">
            <ul>
                <li><a href="">Fotografia e Vídeo</a></li>
                <li><a href="">Edição</a></li>
                <li><a href="pintura.php">Pintura</a></li>
                <li><a href="">Evento</a></li>
                <li><a href="">Música</a></li>
            </ul>
        </nav>
    </div>


    <div class="seleção">
            <label>Categoria:
                <select name="categorias" id="categorias">
                    <option value="">Todas</option>
                    <option value="fotografia e vídeo">Fotografia e Vídeo</option>
                    <option value="edição">Edição</option>
                    <option value="pintura">Pintura</option>
                    <option value="evento">Evento</option>
                    <option value="música">Música</option>
                </select>
            </label>

            <label>Preço Mínimo:
                <input type="number" id="preco_min" min="0" step="10">
            </label>

            <label>Preço Máximo:
                <input type="number" id="preco_max" min="0" step="10">
            </label>

            <label>Avaliação Mínima:
                <select id="rating_min" name="rating_min">
                    <option value="">Todas</option>
                    <option value="1">1 estrela</option>
                    <option value="2">2 estrelas</option>
                    <option value="3">3 estrelas</option>
                    <option value="4">4 estrelas</option>
                    <option value="5">5 estrelas</option>
                </select>
            </label>
        </div>

        <div>
            <h2>Serviços Disponíveis</h2>
            <div class="filtro">

                <?php
                foreach($services as $service){

                    ?>
                    <div class="product">

                        <p><strong>Título:</strong> <?= htmlspecialchars($service['title']) ?></p>
                        <p><strong>Descrição:</strong> <?= htmlspecialchars($service['description']) ?></p>
                        <p><strong>Categoria:</strong> <?= htmlspecialchars($service['category_name']) ?></p>
                        <p><strong>Freelancer:</strong> <?= htmlspecialchars($service['freelancer_name']) ?></p>
                        <p><strong>Preço:</strong> <?= number_format($service['price'], 2, ',', '.') ?> €</p>
                        <p><strong>Entrega:</strong> <?= htmlspecialchars($service['delivery_time']) ?> dias</p>
                        <p><strong>Avaliação média:</strong> <?= isset($service['avg_rating']) ? $service['avg_rating'] : 'Sem avaliações' ?></p>
                        <form method="POST" action="administrar_carrinho.php">
                            <input type="hidden" name="action" value="adicionar">
                            <input type="hidden" name="service_id" value="<?= $service['id'] ?>">
                            <button type="submit">Adicionar ao Carrinho</button>
                        </form>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>  

        <script src="filtro.js"></script>
    </body>
</html>
