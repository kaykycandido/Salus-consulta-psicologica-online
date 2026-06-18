<?php

    include '..\emailphp\email.php';

    $mail-> send();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar a senha - Aluno</title>
    <link rel="stylesheet" href="../css/design.css">
    <link rel="shortcut icon" href="../image/salus.png" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="../script/jquery-3.7.1.js" defer></script>
    <script src="../script/jquery_mask.js" defer></script>
    <script src="../script/script.js" defer></script>
</head>
<body>
    <style>
        .form-modelo{
            width: 28%;
        }
    </style>
    <div class="form-mdl-body">
        <div class="form-modelo">
            <fieldset id="field-logo">
            <a href="../salusWeb/index.html"><img id="logo_salus" src="../image/salus.png" alt="" style="height: 70px; width: 70px;"></a>
            <h1 id="salusNome" style="color: #1e293b;">Salus</h1>
            </fieldset>
            <p class="form-mdl-lbl">Digite o código enviado no email <?php 
                
                include "esconder.php";

                echo ocultarEmail($_SESSION["email"]);

            ?></p>
            <br>
            <form action="novaSenha.php" method="post">

            <div class="form-mdl-campos">
                <label for="" class="form-mdl-lbl">Código</label>
                <input class="form-mdl-input" type="text" name="codigo" maxlength="6" placeholder="000000" required>
            </div>
                <input class="form-mdl-btn"  type="submit" value="Continuar">
                <a href="identificacao.php" class="form-mdl-btn" style="text-decoration: none; text-align: center; justify-content: center;">Voltar</a>
            </form>
        </div>
    </div>
</body>
</html>

