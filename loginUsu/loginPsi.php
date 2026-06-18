<?php
    session_start();
    if(!empty($_SESSION["aluno"]['senha'])){

        header("location:..\salusAluno\salusHome.php");
        exit;
    }
    if(!empty($_SESSION["Psi"]['senha'])){

        header("location:..\salusPsi\salusHome.php");
        exit;
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/design.css">
    <link rel="shortcut icon" href="../image/salus.png" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="../script/jquery-3.7.1.js" defer></script>
    <script src="../script/jquery_mask.js" defer></script>
    <script src="../script/script.js" defer></script>

    <title>Bem-vindo a salus - Faça login</title>
    
</head>
<body>
    <style>
        #loginUsera2{
            color: #3ab34a !important;
            border-bottom: 3px solid #3ab34a !important;
        }
        #btn1{
            background-color: transparent;
        }
    </style>
    <nav class="container"> 
        <div class="lado-2">

            <!-- ! FORMULARIO ! -->
            <form id="form-login" autocomplete="off">
                
                <fieldset id="field-logo">
                <a href="../salusWeb/index.html"><img id="logo_salus" src="../image/salus.png" alt="" style="height: 70px; width: 70px;"></a>
                <h1 id="salusNome">Salus</h1>
                </fieldset>

                <div id="formLoginUser">
                    <a id="loginUsera1" href="loginAluno.php">Aluno</a>
                    <a id="loginUsera2" href="loginPsi.php">Psicólogo</a>
                </div>

                <fieldset class="inpLogin">
                    <legend class="legendLogin">Usuário</legend><br>
                    <input class="inpts-text" type="text" size="30" name="user" id="inputuser" placeholder="Digite seu e-mail ou seu CPF" autocomplete="on" required="required">
                </fieldset>

                <fieldset class="inpLogin">
                    <legend class="legendLogin">Senha</legend><br>
                    <input class="inpts-text" type="password" size="30" name="senha" id="inputsenha" placeholder="Digite sua senha" autocomplete="current-password" required="required">
                    <span id="msgerro"></span>
                </fieldset>

                <input type="hidden" id="usuarioLogin" name="User" value="Psi">
                
                <u id="btn-alterarSenha">Esqueceu sua senha?<a href="../altSenha/identificacao.php" >Clique aqui</u></a>

                    <input onclick="logarSalus()" class="btn-form" type="button" value="Acessar" name="login">

                    <a class="btn-form" id="btn-1"  href="../salusPsi/finalizarPerfil/identificacao.php">Primeiro acesso</a>

            </form>
            </div>
            <div class="lado-1">
                <section id="recepcao">
                <h2 id="terapia-2">Cuidando da sua saúde mental para um melhor aprendizado, comportamento e desenvolvimento social.</h2>
                <div id="terapia-1"><img  src="../image/CONSULTASALUS.png" alt="" style="height: 300px; width: 400px;"></div>
                
            </section>
            </div>
       
    </nav>
</body>
</html>