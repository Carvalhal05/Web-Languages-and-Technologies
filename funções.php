<?php
    function head_pages(){
?>

        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" type="image/jpg" href="logo.jpg">
        <title>Art Space</title>
        <link rel="stylesheet" href="style_home_page.css">
<?php
    }
?>

<?php 
    function login(){
?>
        <div class="topo">
        <h1>ArtSpace</h1>
        <?php if (isset($_SESSION['user_name'])): ?>
            <span>Olá, <?= htmlspecialchars($_SESSION['user_name']); ?>!</span>
            <a class="link" href="conta.php">Meus Dados</a>

            <?php if (isset($_SESSION['is_freelancer']) && $_SESSION['is_freelancer'] == 1): ?>
                <a class="link" href="meus_servicos.php"> Meus Serviços</a>
            <?php else: ?>
                <a class="link" href="tornar_freelancer.php"> Torna-te Freelancer</a>
            <?php endif; ?>

            <a class="link" href="carrinho.php">Carrinho</a>
            <a class="link" href="pedidos_cliente.php">Histórico</a>
            <a class="link" href="logout.php">Sair</a>

        <?php else: ?>
            <a class="link" href="cadastro.php">Cadastre-se</a>
            <a class="link" href="login.php">Login</a>
        <?php endif; ?>
    </div>
<?php
    }
?>

<?php //NAV BAR
    function mostrar_serviços(PDO $db, ?string $categoria = null): array {
    if ($categoria) {
        $stmt = $db->prepare("
            SELECT Services.*, Categories.name AS category_name, Users.name AS freelancer_name
            FROM Services
            JOIN Categories ON Services.category_id = Categories.id
            JOIN Users ON Services.freelancer_id = Users.id
            WHERE Categories.name = :categoria
        ");
        $stmt->bindParam(':categoria', $categoria);
        $stmt->execute();
    } else {
        $stmt = $db->query("
            SELECT Services.*, Categories.name AS category_name, Users.name AS freelancer_name
            FROM Services
            JOIN Categories ON Services.category_id = Categories.id
            JOIN Users ON Services.freelancer_id = Users.id
        ");
    }

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>


<?php

    function filtrar_categorias(){

        $db = new PDO('sqlite:db.db');
        $stmt = $db->prepare("
            SELECT Services.id, Services.title, Services.description, Categories.name as category_name, Users.name as freelancer_name, Services.price,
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
        $db = new PDO('sqlite:db.db');

        $sql = "
            SELECT Services.id, Services.title, Services.description, Categories.name as category_name, Users.name as freelancer_name, Services.price,
            AVG(Reviews.rating) as avg_rating
            FROM Services
            JOIN Categories ON Services.category_id = Categories.id
            JOIN Users ON Services.freelancer_id = Users.id
            LEFT JOIN Reviews ON Reviews.service_id = Services.id
            WHERE 1=1
        ";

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
            $sql .= " HAVING avg_rating >= :rating";
        }

        $stmt = $db->prepare($sql);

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
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

?>

<?php

    function pedidos_clientes(PDO $db, ?int  $status_id=null){
        $sql ="
                SELECT Orders.id AS id, Orders.order_date AS date, Users.name AS name, Services.title AS title, Services.price AS price,Status.name AS status
                FROM Orders
                JOIN Users ON Orders.client_id = Users.id
                JOIN Services ON Orders.service_id = Services.id
                JOIN Status ON Orders.status_id = Status.id
            ";
        if ($status_id !== null) {
            $sql .= " WHERE Orders.status_id = :status";
            $sql .= " ORDER BY Orders.order_date DESC";
            $stmt = $db->prepare($sql);
            $stmt->bindParam(':status', $status_id, PDO::PARAM_INT);
        }else{
            $stmt = $db->prepare($sql);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }


?>

<?php

    function salvar_avaliacao(PDO $db, int $order_id, int $user_id, ?int $rating, ?string $review_text) {

    $stmt = $db->prepare("INSERT INTO Reviews (order_id, client_id, rating, review_text) VALUES (:order_id, :client_id, :rating, :review_text)");
    return $stmt->execute([':order_id' => $order_id, ':client_id' => $user_id, ':rating' => $rating, ':review_text' => $review_text,]);

    }

?>