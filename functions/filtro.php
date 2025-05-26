<?php
    session_start();
    include_once("../functions/funcoes.php");
    header("Content-Type: application/json");

    $categoria = $_POST['categoria'] ?? '';
    $preco_min = isset($_POST['preco_min']) && $_POST['preco_min'] !== '' ? floatval($_POST['preco_min']) : null;
    $preco_max = isset($_POST['preco_max']) && $_POST['preco_max'] !== '' ? floatval($_POST['preco_max']) : null;
    $rating_min = (isset($_POST['rating_min']) && is_numeric($_POST['rating_min'])) ? intval($_POST['rating_min']) : null;

    $servicos = filtrar_categorias_preco_rating($categoria, $preco_min, $preco_max, $rating_min);
    echo json_encode($servicos);
?>