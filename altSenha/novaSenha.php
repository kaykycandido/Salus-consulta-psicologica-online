<?php
    session_start();
    
    if(isset($_SESSION["aluno"]["nomeAluno"]) || isset($_SESSION['Psi']['nome'])){
                $_SESSION["user"]= "Psi";
    }else{

        $codigo = $_POST["codigo"];
        
        if($codigo != $_SESSION["pin"]){

            exit(header("location:identificacao.php"));
        }
        
    }
 

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alteração de senha</title>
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
            max-width: 450px;
        }
        .form-mdl-btn{
            margin-top: 4px;
        }
    </style>
    <div class="form-mdl-body" >
        <section class="form-modelo">
            <form action="alterarSenha.php" method="POST">
                <h2 class="form-mdl-title">Criar nova senha</h2>
                
                <br>

                <div class="form-mdl-campos">
                    <label class="form-mdl-lbl">Nova senha</label>
                    <input class="form-mdl-input" id="cpf" name="novaSenha" type="password" placeholder="Digite aqui" required>
                </div>
                <div class="form-mdl-campos">
                    <label class="form-mdl-lbl">Confirmar senha</label>
                    <input class="form-mdl-input" id="cpf" name="confSenha" type="password" placeholder="Digite aqui" required>
                </div>
                    <br>
                <div class="form-mdl-campos">
                    <input class="form-mdl-btn" type="submit" value="Alterar senha">
                    <a href="../salusAluno/perfilAluno.php" class="form-mdl-btn" style="text-decoration: none; text-align: center; justify-content: center;">Voltar</a>
                </div>
            </form>
        </section>
    </div>
</body>
</html>