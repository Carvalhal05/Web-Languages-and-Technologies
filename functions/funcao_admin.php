<?php
    session_start();
    include_once('functions/register.php');

    function mostrar_user(PDO $db){

        $stmt = $db->prepare("SELECT * FROM Users ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function atualizar_user($db, $id, $username, $name, $email, $is_freelancer, $is_admin){
        $stmt = $db->prepare('
        UPDATE users 
        SET username = ?, name = ?, email = ?, is_freelancer = ?, is_admin = ? 
        WHERE id = ?
        ');
        $stmt->execute([$username, $name, $email, $is_freelancer, $is_admin, $id]);
    }

    function adicionar_categoria($db,$nome) {
        $stmt = $db->prepare("INSERT INTO Categories (name) VALUES (?)");
        return $stmt->execute([$nome]);
    }

    function deletar_categoria($db,$nome) {
        $stmt = $db->prepare("DELETE FROM Categories WHERE name = ?");
        return $stmt->execute([$nome]);
    }

    function obter_categorias($db) {
        $stmt = $db->query("SELECT * FROM Categories");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

?>