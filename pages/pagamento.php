<?php 
    session_start();
    include_once('../functions/register.php');
    include_once('../functions/funções.php');
?>

<!DOCTYPE html>
    <html lang="pt">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Pagamento</title>
            <link rel="icon" type="image/jpg" href="../images/logo.jpg">
            <link rel="stylesheet" href="../css/style.css">
        </head>
        <body>
            <a href="../pages/carrinho.php" class="voltar">&#8592;</a>
            <div class="box">
                <form method="POST">
                    <fieldset>
                        <legend><b>Pagamento</b></legend>
                        <br>
                        <br>
                        <div class="inputBox">
                            <input type="text" name="nomeCratao" id="nomeCratao" class="inputUser" required>
                            <label for="nomeCratao" class="labelInput">Nome no cartão:</label>
                        </div>
                        <br>
                        <br>
                        <div class="inputBox">
                            <input type="text" name="Ncartao" id="Ncartao" class="inputUser" required>
                            <label for="Ncartao" class="labelInput">Número de cartão</label>
                        </div>
                        <br>
                        <br>
                        <div class="inputBox">
                            <input type="text" name="valCartao" id="valCartao" class="inputUser" required>
                            <label for="valCartao" class="labelInput">Validade do cartão (MM/AA)</label>
                        </div>
                        <br>
                        <br>
                        <div class="inputBox">
                            <input type="text" name="NSeg" id="NSeg" class="inputUser" required>
                            <label for="NSeg" class="labelInput">Código de segurança</label>
                        </div>
                        <br>
                        <br>
                        <a href="../pages/home.php" class="buttonSubmit">Simular Pagamento</a>
                    </fieldset>
                </form>
            </div>
        </body>
    </html>