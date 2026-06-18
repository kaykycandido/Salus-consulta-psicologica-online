<?php
        

        $email= filter_input(INPUT_POST,'cpfPsi', FILTER_SANITIZE_EMAIL);


    if(!empty($email)){
           
       
        
        //USAR O CAMINHO ABSOLUTO/COMPLETO
        include "..\..\connBanco\conexao.php";

        $pdo=conectar();

            $sql = "select * from ".$tblPsi." where email=:user;";

            $resultado = $pdo->prepare($sql);
            $resultado->bindValue(":user",$email);
            $resultado->execute();

            $dados = $resultado->fetch(PDO::FETCH_ASSOC);

            if($dados){
                session_start();
                
                $_SESSION['Psi'] = $dados;
                header('location:finalizarPerfil.php');
                exit;
            }
        }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/design.css">
    <link rel="shortcut icon" href="../../image/salus.png" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="../../script/jquery-3.7.1.js" defer></script>
    <script src="../../script/jquery_mask.js" defer></script>
    <script src="../../script/script.js" defer></script>

    <title>Complete seu perfil - Salus</title>
</head>
<body>
      <style>
    .form-modelo{
      max-width: 470px;
    }

    h1{
      margin-bottom: 0;
      margin-top: 8px;
    }
    h2{
      margin-top: 0%;
    }
  </style>
    <div class="form-mdl-body">
        <div class="form-modelo">
        <fieldset id="field-logo">
            <a href="../salusWeb/index.html"><img id="logo_salus" src="../../image/salus.png" alt="" style="height: 70px; width: 70px;"></a>
            <h1 id="salusNome" style="color: #1e293b;">Salus</h1>
        </fieldset>
            <form action="identificacao.php" method="POST">
                
                <h2 class="form-mdl-title">Complete o seu perfil</h2>
                <p class="form-mdl-subtitle">informe seu email para localizar sua conta aprovada.</p>
                <br>
                
                <div class="form-mdl-campos">
                    <label class="form-mdl-lbl" for="cpf">Email</label>
                    <input class="form-mdl-input" type="text" id="cpf" name="cpfPsi" placeholder="Digite o email cadastrado" required>
                </div>
                    <br>
                    <input class="form-mdl-btn" type="submit" value="Próximo">
                    <a href="../../loginUSu/loginPsi.php" class="form-mdl-btn" style="text-decoration: none; text-align: center; justify-content: center;">Voltar</a>
            </form>
        </div>
    </div>
</body>
</html>


