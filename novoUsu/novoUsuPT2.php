<?php

  if(empty($_POST["cpfAluno"])){

    header("location: novoUsuPT1.html");

  }

  session_start();

  $_SESSION["NovoAluno"]["cpf"] = $_POST["cpfAluno"];

  // NOME DAS ESCOLAS -------------------------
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
  <meta class="form-mdl-input" name="viewport" content="width=device-width, initial-scale=1" />
 
  <link rel="stylesheet" href="../css/design.css">
  <link rel="shortcut icon" href="../image/salus.png" type="image/x-icon">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <script src="../script/jquery-3.7.1.js" defer></script>
  <script src="../script/jquery_mask.js" defer></script>
  <script src="../script/script.js" defer></script> 
  
  <title>Preencha seus dados - Crie sua conta</title>
</head>
<body>
  <div class="form-mdl-body">
  <div class="form-modelo">  
    <form id="formNovoAluno" action="novoUsuPT3.php" method="POST">

      <fieldset id="field-logo">
      <a href="../salusWeb/index.html"><img id="logo_salus" src="../image/salus.png" alt="" style="height: 70px; width: 70px;"></a>
        <h1 id="salusNome" style="color: #1e293b;">Salus</h1>
      </fieldset>
      
      <h3 class="form-mdl-title">Seja bem vindo a Salus <br> Prencha  seus dados pessoais</h3>
      
      <div class="form-mdl-campos">
        <label class="form-mdl-lbl">Nome</label>
        <input type="text" id="nome" class="form-mdl-input" name="nomeAluno" placeholder="Digite aqui" required >
      </div>

      <div class="form-mdl-campos">
        <label class="form-mdl-lbl">Sobrenome</label>
        <input type="text" id="sobrenome" class="form-mdl-input" name="sobrenomeAluno" placeholder="Digite aqui" required >
      </div>

      <div class="form-mdl-campos">
        <label class="form-mdl-lbl" for=""><input type="checkbox" class="form-mdl-input" name="checkNome" id="checkNome"> Desejo informar meu nome social</label>
        <input type="text" id="nomeSocial" class="form-mdl-input" name="nomeSocial" disabled>
      </div>

      <div class="form-mdl-campos">
        <label class="form-mdl-lbl" for="nascimento">Data de Nascimento</label>
        <input type="date" id="nascimento" class="form-mdl-input" name="dataNasc" max="2026-12-31" required>
      </div>

      <div class="form-mdl-campos">
        <label class="form-mdl-lbl" for="nascimento">Qual o seu gênero?<span style="color: red;"> *</span></label>
        <select class="form-mdl-input" class="form-mdl-input" name='generoAluno' class="form-mdl-lbl" required>
          <option class="form-mdl-input" style="display: none;">Selecione seu gênero...</option>
          <option class="form-mdl-input" value="Mulher">Mulher</option>
          <option class="form-mdl-input" value="Homem">Homem</option>
          <option class="form-mdl-input" value="Prefiro não dizer">Prefiro não dizer</option>
        </select>
      </div>

      <div class="form-mdl-campos">
        <label class="form-mdl-lbl" for="email">Email</label>
        <input type="email" id="email" class="form-mdl-input" name="email" placeholder="Digite aqui" required>
      </div>

      <div class="form-mdl-campos">
        <label class="form-mdl-lbl" for="telefone">Telefone</label>
        <input type="tel" id="fone" class="form-mdl-input" name="telefone" placeholder="Digite aqui" required onclick="mascaras()">
      </div>

      <div class="form-mdl-campos">
        <label class="form-mdl-lbl" for="nascimento">Qual o nome da sua Escola?<span style="color: red;"> *</span></label>
        <select class="form-mdl-input" class="form-mdl-input" name='escolaAluno' class="form-mdl-lbl">
          <option class="form-mdl-input" style="display: none;">Selecione sua escola...</option>
        <?php
        if(count($escola) > 0){

          foreach($escola as $indice => $escolas){
            echo"<option class='form-mdl-input' value='".$escolas["nome"]."'>".$escolas["nome"]."</option>";
          };
        };
        ?>
        </select>
      </div>

      <div class="form-mdl-campos">
        <label class="form-mdl-lbl" for="nascimento">Senha</label>
        <input type="password" id="senha" class="form-mdl-input" oninput="senhas()" name="senha" placeholder="Digite sua senha" minlength="8" maxlength="16" required>
        <span class="msgsenha" style="color: red; font-size:12px;"></span>
      </div>

      <div class="form-mdl-campos">
        <label class="form-mdl-lbl" for="nascimento">Confirme sua senha</label>
        <input type="password" id="confSenha" class="form-mdl-input" oninput="senhas()" name="confSenha" placeholder="Confirme sua senha" minlength="8" maxlength="16" required>
        <span class="msgsenha" style="color: red; font-size:12px;"></span>
      </div>
 
      <button  id="submitbtn" class="form-mdl-btn" type="submit" disabled="disabled">Próximo</button>
    </form>
  </div>
</div>
</body>
</html>