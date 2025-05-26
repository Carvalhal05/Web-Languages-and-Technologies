<?php
    function head_pages(){
?>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" type="image/jpg" href="images/logo.jpg">
        <title>Art Space</title>
        <link rel="stylesheet" href="../css/style_home_page.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<?php
    }
?>

<?php 
    function login(){
?>
        <div class="topo">
        <h1>ArtSpace</h1>

        <?php if (isset($_SESSION['user_name'])): ?>
            <a class="link" href="../pages/home.php"><i class="fas fa-home"></i></a>

            <?php if(isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1): ?>
                <a class="link" href="../pages/admin.php">Admin</a>
            <?php endif; ?>

            <?php if (isset($_SESSION['is_freelancer']) && $_SESSION['is_freelancer'] == 1): ?>
                <a class="link" href="../pages/meus_servicos.php">Freelancer</a>

            <?php else: ?>
                <a class="link" href="../functions/tornar_freelancer.php">Freelancer</a>
            <?php endif; ?>

            <a class="link" href="../pages/pedidos_clientes.php">Histórico</a>
            <a class="link" href="../pages/carrinho.php"><i class="fas fa-shopping-cart"></i></a>
            <a class="link" href="../pages/conta.php"><i class="fas fa-user"></i></a>
            <a class="link" href="../functions/logout.php"><i class="fas fa-sign-out-alt"></i></a>

        <?php else: ?>
            <a class="link" href="../pages/cadastro.php">Cadastre-se</a>
            <a class="link" href="../pages/login.php">Login</a>
        <?php endif; ?>
    </div>
<?php
    }
?>

<?php 
    function header_freelancer(){
?>
    <div class="topo">
    <h1>ArtSpace</h1>

    <a class="link" href="../pages/home.php"><i class="fas fa-home"></i></a>

    <a class="link" href="../pages/criar_servico.php"><i class="fas fa-plus"></i></a>
    <a class="link" href="../pages/minhas_encomendas.php"><i class="fas fa-clipboard-list"></i></a>
    <a class="link" href="../pages/conta.php"><i class="fas fa-user"></i></a>
    <a class="link" href="../functions/logout.php"><i class="fas fa-sign-out-alt"></i></a>
    
    </div>
<?php
    }
?>


<?php

    function filtrar_categorias(){

        $db = new PDO('sqlite:../db.db');
        $stmt = $db->prepare("
            SELECT Services.id, Services.title, Services.description, Categories.name as category_name, Users.name as freelancer_name, Services.price, Services.media_path as media,
            AVG(Reviews.rating) as avg_rating
            FROM Services
            JOIN Categories ON Services.category_id = Categories.id
            JOIN Users ON Services.freelancer_id = Users.id
            LEFT JOIN Reviews ON Reviews.service_id = Services.id
            GROUP BY Services.id
            ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

?>

<?php

    function filtrar_categorias_preco_rating($categoria, $preco_min, $preco_max, $rating) {
        $db = new PDO('sqlite:../db.db');

        $user_id = $_SESSION['user_id'];

        $sql = "
            SELECT Services.*, Categories.name AS category_name, Users.name AS freelancer_name, Services.media_path as media,
            ROUND(AVG(Reviews.rating), 0) AS avg_rating
            FROM Services
            JOIN Categories ON Services.category_id = Categories.id
            JOIN Users ON Services.freelancer_id = Users.id
            LEFT JOIN Reviews ON Reviews.service_id = Services.id
            WHERE 1=1
        ";

        if (!is_null($user_id)) {
            $sql .= " AND Services.freelancer_id != :user_id";
        }

        if (trim($categoria) !== "") {
            $sql .= " AND Categories.name = :categoria COLLATE NOCASE";
            
        }
        if (is_numeric($preco_min)) {
            $sql .= " AND Services.price >= :preco_min";
        }
        if (is_numeric($preco_max)) {
            $sql .= " AND Services.price <= :preco_max";
        }

        $sql .= " GROUP BY Services.id";
        
         if (is_numeric($rating)) {
            $sql .= " HAVING CAST(ROUND(AVG(Reviews.rating), 0) AS INTEGER) >= :rating";
        }

        $stmt = $db->prepare($sql);

        if (!is_null($user_id)) {
            $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        }
        if (trim($categoria) !== "") {
            $stmt->bindValue(':categoria', $categoria, PDO::PARAM_STR);
        }
        if (is_numeric($preco_min)) {
            $stmt->bindValue(':preco_min', $preco_min);
        }
        if (is_numeric($preco_max)) {
            $stmt->bindValue(':preco_max', $preco_max);
        }
        if (is_numeric($rating)) {
            $stmt->bindValue(':rating', $rating);
            $stmt->bindValue(':rating', $rating, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

?>

<?php

    function pedidos_clientes(PDO $db, int $client_id, ?int  $status_id=null){
        $sql ="
                SELECT Orders.id AS id, Orders.order_date AS date, freelancer.name AS name, Services.title AS title, Services.price AS price,Status.name AS status
                FROM Orders
                JOIN Services ON Orders.service_id = Services.id
                JOIN Users AS freelancer ON Services.freelancer_id = freelancer.id
                JOIN Status ON Orders.status_id = Status.id
                WHERE Orders.client_id = :client_id
            ";
        if ($status_id !== null) {
        $sql .= " AND Orders.status_id = :status";
        }
        $sql .= " ORDER BY Orders.order_date DESC";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':client_id', $client_id, PDO::PARAM_INT);
        if ($status_id !== null) {
            $stmt->bindParam(':status', $status_id, PDO::PARAM_INT);
        }
            $stmt->execute();
            return $stmt->fetchAll();
    }
?>

<?php

    function salvar_avaliacao(PDO $db, int $service_id, int $client_id, ?int $rating, ?string $review_text) {
        $stmt = $db->prepare("INSERT INTO Reviews (service_id, client_id, rating, review_text) VALUES (:service_id, :client_id, :rating, :review_text)");
        return $stmt->execute([':service_id' => $service_id,':client_id' => $client_id,':rating' => $rating,':review_text' => $review_text,]);
    }

?>

<?php
function footer() {
?>
    <footer class="footer">
        <div class="footer-content">
            <p>&copy; <?= date("Y") ?> ArtSpace. Todos os direitos reservados.</p>
            <p>Contactos: suporte@artspace.com | Tel: +351 912 345 678</p>
        </div>
    </footer>
<?php
}
?>