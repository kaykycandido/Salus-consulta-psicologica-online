<?php
      session_start();

      $_SESSION["NovoAluno"]["nome"] = $_POST["nomeAluno"];
      $_SESSION["NovoAluno"]["sobrenome"] = $_POST["sobrenomeAluno"];

      //Nome Social;
      if(empty($_POST["nomeSocial"])){
        $_SESSION["NovoAluno"]["nSocial"] =  "Não informado";
      }
      else{
        $_SESSION["NovoAluno"]["nSocial"] = $_POST["nomeSocial"];
      }
      $_SESSION["NovoAluno"]["dataNasc"] = $_POST["dataNasc"];
      $_SESSION["NovoAluno"]["generoAluno"] = $_POST["generoAluno"];
      $_SESSION["NovoAluno"]["email"] = $_POST["email"];
      $_SESSION["NovoAluno"]["fone"] = $_POST["telefone"];
      $_SESSION["NovoAluno"]["escola"] = $_POST["escolaAluno"];
      $_SESSION["NovoAluno"]["senha"] = $_POST["senha"];
      $_SESSION["NovoAluno"]["confSenha"] = $_POST["confSenha"];

    /*------------------------------------------------------------------*/
      include "..\connBanco\conexao.php";
              
      $pdo=conectar();

      $sql = "select nome from ".$tblEscola.";";

      $resultado = $pdo->prepare($sql);
      $resultado->execute();

      $escola = $resultado->fetchAll(PDO::FETCH_ASSOC);
?>

<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  
  <link rel="stylesheet" href="../css/design.css">
  <link rel="shortcut icon" href="../image/salus.png" type="image/x-icon">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <script src="../script/jquery-3.7.1.js" defer></script>
  <script src="../script/jquery_mask.js" defer></script>
  <script src="../script/script.js" defer></script>

  <title>Confirme seus dados - Crie sua conta</title>
</head>
<body class="form-mdl-body">
  <style>
   .new-type{
    background-color: #f8faf8;
   }
  </style>
  <div class="form-modelo">
    <form action="novoUsuInclusão.php" method="POST">
      <fieldset id="field-logo">
      <a href="../salusWeb/index.html"><img id="logo_salus" src="../image/salus.png" alt="" style="height: 70px; width: 70px;"></a>
        <h1 id="salusNome" style="color: #1e293b;">Salus</h1>
      </fieldset>
      
      <h3 class="form-mdl-title">Confime seus dados e finalize seu cadastro</h3>
      
      <div class="form-mdl-campos">
        <label class="form-mdl-lbl">Nome</label>
        <input class="new-type form-mdl-input" type="text" id="nome" name="ConfNomeAluno" value="<?php echo $_SESSION["NovoAluno"]["nome"]; ?>" readonly="readonly">
      </div>

      <div class="form-mdl-campos">
        <label class="form-mdl-lbl">Sobrenome</label>
        <input class="new-type form-mdl-input" type="text" id="sobrenome" name="ConfSobrenomeAluno" placeholder="Digite aqui" value="<?php echo $_SESSION["NovoAluno"]["sobrenome"]; ?>" readonly="readonly">
      </div>

      <div class="form-mdl-campos">
        <label for="">Nome social</label>
        <input class="new-type form-mdl-input" type="text" id="nomeSocial" name="ConfNSocial" value="<?php echo $_SESSION["NovoAluno"]["nSocial"]; ?>" readonly="readonly">
      </div>

      <div class="form-mdl-campos">
        <label class="form-mdl-lbl">CPF</label>
        <input class="new-type form-mdl-input" type="text" id="cpf" name="ConfCpf" value="<?php echo $_SESSION["NovoAluno"]["cpf"]; ?>" placeholder="000.000.000-00" maxlength="11" readonly="readonly" onclick="mascaras()" >
      </div>

      <div class="form-mdl-campos">
        <label for="nascimento">Data de Nascimento</label>
        <input class="new-type form-mdl-input" type="date" id="nascimento" name="ConfDataNasc" value="<?php echo $_SESSION["NovoAluno"]["dataNasc"] ?>" max="2026-12-31" readonly="readonly">
      </div>

      <div class="form-mdl-campos">
        <label class="form-mdl-lbl" for="nascimento">Qual o seu gênero?<span style="color: red;"> *</span></label>
        <select class="form-mdl-input" class="form-mdl-input" name='generoAluno' class="form-mdl-lbl" readonly="readonly">
          <option class="form-mdl-input" value="<?php $_SESSION["NovoAluno"]["generoAluno"];?>" style="display: none;" readonly="readonly"><?php echo $_SESSION["NovoAluno"]["generoAluno"];?></option>
          <option class="form-mdl-input" value="Mulher">Mulher</option>
          <option class="form-mdl-input" value="Homem">Homem</option>
          <option class="form-mdl-input" value="Prefiro não dizer">Prefiro não dizer</option>
        </select>
      </div>

      <div class="form-mdl-campos">
        <label for="email">Email</label>
        <input class="new-type form-mdl-input" type="email" id="email" name="ConfEmail" value="<?php echo $_SESSION["NovoAluno"]["email"]; ?>" readonly="readonly">
      </div>

      <div class="form-mdl-campos">
        <label for="telefone">Telefone</label>
        <input class="new-type form-mdl-input" type="tel" id="fone" name="ConfFone" value="<?php echo $_SESSION["NovoAluno"]["fone"]; ?>" readonly="readonly" onclick="mascaras()">
      </div>

       <div class="form-mdl-campos">
        <label class="for-mdl-lbl" for="nascimento">Nome da sua Escola?</label>
        <select class="new-type , form-mdl-input" name="confEscolaAluno" readonly="readonly">
        <option class="new-type form-mdl-input" value="<?php $_SESSION["NovoAluno"]["escola"];?>" style="display: none;" readonly="readonly"><?php echo $_SESSION["NovoAluno"]["escola"];?></option>
        <?php
        if(count($escola) > 0){

          foreach($escola as $indice => $escolas){
            echo"<option  class='form-mdl-input' value='".$escolas["nome"]."'>".$escolas["nome"]."</option>";
          };
        };
        ?>
        </select>
      </div>

          <input type="hidden" name="sttsAluno" value="A">

      <button class="form-mdl-btn" type="button" id="alterarDados">Editar</button>
      <button class="form-mdl-btn"  type="submit">Finalizar</button>
    </form>
  </div>
</body>
</html>