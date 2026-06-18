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
      max-width: 470px;
    }

    h1{
      margin-bottom: 0;
      margin-top: 8px;
    }
    h2{

    }
  </style>
    <div class="form-mdl-body">
        
        <div class="form-modelo">
        <fieldset id="field-logo">
            <a href="../salusWeb/index.html"><img id="logo_salus" src="../image/salus.png" alt="" style="height: 70px; width: 70px;"></a>
            <h1 id="salusNome" style="color: #1e293b;">Salus</h1>
        </fieldset>
            <form id="" action="identificacao.php" method="POST">
                
                <h2 class="form-mdl-title">Digite seu cpf para identificação</h2>
                <br>
                
                <div class="form-mdl-campos">
                    <label class="form-mdl-lbl" for="">CPF</label>
                    <input class="form-mdl-input" type="text" id="cpf" name="cpf_update" placeholder="Digite o seu CPF" required onclick="mascaras()">
                </div>
                    <br>
                    <input class="form-mdl-btn" type="submit" value="Próximo">
                    <a href="../loginUSu/loginAluno.php" class="form-mdl-btn" style="text-decoration: none; text-align: center; justify-content: center;">Voltar</a>
            </form>
        </div>
    </div>
</body>
</html>

<?php
        //var_dump($_POST);

    if(!empty($_POST["cpf_update"])){
           

        $cpf= filter_input(INPUT_POST,'cpf_update', FILTER_SANITIZE_NUMBER_INT);
        $cpf= str_replace("-","", $cpf);
        //USAR O CAMINHO ABSOLUTO/COMPLETO
        include "..\connBanco\conexao.php";
            
         $pdo=conectar();

        $sql = "select * from ".$tblAluno.
        " where cpf=:user;";

        $resultado = $pdo->prepare($sql);
        $resultado->bindValue(":user",$cpf);
        $resultado->execute();

        $dados = $resultado->fetch(PDO::FETCH_ASSOC);
        
        if(empty($dados)){

            $pdo=conectar();

            $sql = "select * from ".$tblPsi.
            " where cpf=:user;";

            $resultado = $pdo->prepare($sql);
            $resultado->bindValue(":user",$cpf);
            $resultado->execute();

            $dados = $resultado->fetch(PDO::FETCH_ASSOC);


            if($cpf == $dados["cpf"]){
            session_start();

                $_SESSION["nomeAluno"] = $dados["nome"];
                $_SESSION["cpf"] = $dados["cpf"];
                $_SESSION["senha"]= $dados["senha"];
                $_SESSION["email"]= $dados["email"];
                $_SESSION["user"]= "Psi";
                

                header('location:codigoEmail.php');
                exit;
            }
                
        }else{

            if($cpf == $dados["cpf"]){

                session_start();

                $_SESSION["nomeAluno"] = $dados["nomeAluno"];
                $_SESSION["nomeSocial"] = $dados["nomeSocial"];
                $_SESSION["cpf"] = $dados["cpf"];
                $_SESSION["senha"]= $dados["senha"];
                $_SESSION["email"]= $dados["email"];

                header('location:codigoEmail.php');
                exit;
            }
        }
    }
?>
