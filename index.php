<?php session_start();?>
<?php include_once('../ltw_proj/functions/funcoes.php');?>

<!DOCTYPE html>
<html lang="pt">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Art Space</title>
        <link rel="icon" type="image/jpg" href="images/logo.jpg">
        <link rel="stylesheet" href="css/style_index.css">
        
    </head>

    <body>
        <div class="landing">
            <div class="overlaying">
                <div class="buttons">
                    <a href="../pages/login.php" class="btn">Login</a>
                    <a href="../pages/cadastro.php" class="btn">Criar Conta</a>
                </div>
            </div>
        </div>
        <?php footer();?>
    </body>
</html>
