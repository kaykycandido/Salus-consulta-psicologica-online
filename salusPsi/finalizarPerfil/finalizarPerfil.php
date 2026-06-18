<?php
session_start();

  if(empty($_SESSION['Psi'])){
      header("location:identificacao.php");
      exit();
  }
      

?>

<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  
  <link rel="stylesheet" href="../../css/design.css">
  <link rel="shortcut icon" href="../../image/salus.png" type="image/x-icon">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <script src="../../script/jquery-3.7.1.js" defer></script>
  <script src="../../script/jquery_mask.js" defer></script>
  <script src="../../script/script.js" defer></script>

  <title>Complete seu perfil - Salus</title>
</head>
<body class="form-mdl-body">
  <style>
   .new-type{
    background-color: #f8faf8;
   }
  .form-modelo{
    max-width: 40%;
  }
  @media (max-width:768px){

    form{
        width:100%;
    }

    .row{
        flex-direction:column;
    }

    .row input,
    .row select{
        width:100%;
    }

}
  </style>
  <div class="form-modelo">
    <form action="finalizar.php" method="POST">
      <fieldset id="field-logo">
      <a href="../../salusWeb/index.html"><img id="logo_salus" src="../../image/salus.png" alt="" style="height: 70px; width: 70px;"></a>
        <h1 id="salusNome" style="color: #1e293b;">Salus</h1>
      </fieldset>
      
        <h3 class="form-mdl-title">
            Complete seu perfil profissional
        </h3>

        <p class="form-mdl-subtitle">
            Sua conta foi aprovada! Precisamos de algumas <br>informações para concluir a configuração do seu perfil.
        </p>
      
      <div class="form-mdl-campos">

    <label>Nome</label>

    <input
        class="new-type form-mdl-input"
        type="text"
        value="<?php echo $_SESSION['Psi']['nome']; ?>"
        readonly>

    </div>

    <div class="form-mdl-campos">

    <label>Email</label>

    <input
        class="new-type form-mdl-input"
        type="email"
        value="<?php echo $_SESSION['Psi']['email']; ?>"
        readonly>

    </div>

      <div class="form-mdl-campos">

    <label>CPF <span style="color:red">*</span></label>

    <input
        class="form-mdl-input"
        type="text"
        id="cpf"
        name="cpfPsi"
        placeholder="000.000.000-00" onclick="mascaras()">

    </div>

      <div class="form-mdl-campos">

    <label>Data de nascimento <span style="color:red">*</span></label>

    <input
        class="form-mdl-input"
        type="date"
        name="dataNascPsi">

    </div>

      <div class="form-mdl-campos">
        <label class="form-mdl-lbl" for="nascimento">Qual o seu gênero?<span style="color: red;"> *</span></label>
        <select class="form-mdl-input" class="form-mdl-input" name='generoPsi' class="form-mdl-lbl">
          <option class="form-mdl-input" style="display: none;">Selecione...</option>
          <option class="form-mdl-input" value="Mulher">Mulher</option>
          <option class="form-mdl-input" value="Homem">Homem</option>
          <option class="form-mdl-input" value="Prefiro não dizer">Prefiro não dizer</option>
        </select>
      </div>

      <div class="form-mdl-campos">
        <label class="form-mdl-lbl" for="nascimento">Senha</label>
        <input type="password" id="senha" class="form-mdl-input" name="senhaPsi" placeholder="Digite sua senha" minlength="8" maxlength="16" required>
        <span class="msgsenha" style="color: red; font-size:12px;"></span>
      </div>

      <button class="form-mdl-btn" type="submit">
          Continuar
      </button>
    </form>
  </div>
</body>
</html>