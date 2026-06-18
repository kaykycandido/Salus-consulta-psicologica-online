<?php
      session_start();
    /*------------------------------------------------------------------*/
      include "..\connBanco\conexao.php";
              
      $pdo=conectar();

        $sqlFoto = "select fotoPerfil from ".$tblPsi." where idPsicologo=:v1;";
        $perfil = $pdo->prepare($sqlFoto);
        $perfil->bindValue(":v1",$_SESSION["Psi"]["idPsicologo"]);
        $perfil->execute();

        unset($_SESSION["Psi"]["fotoPerfil"]);

        $foto=$perfil->fetch(PDO::FETCH_ASSOC);
        $_SESSION["Psi"]["fotoPerfil"] = $foto["fotoPerfil"];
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

  <title>Alterar meus dados</title>
</head>
<body class="form-mdl-body">
  <style>
   .new-type{
    background-color: #f8faf8;
   }

   .foto-area{
    min-width:220px;

    display:flex;
    flex-direction:column;
    align-items:center;
}

.foto-area img{
    width:180px;
    height:180px;

    border-radius:50%;

    object-fit:cover;

    border:5px solid #39BA4B;
}

.btn-foto{
    margin-top:15px;

    background:#39BA4B;
    color:white;

    border:none;
    font-size: 10px;
    padding:8px 10px;

    border-radius:10px;

    cursor:pointer;
}
  </style>
  <div class="form-modelo">
    <form action="alterar.php" method="POST">
      
            <div class="foto-area">
                    <?php if(!empty($_SESSION["Psi"]["fotoPerfil"])){?>
                        <img src="<?= $_SESSION["Psi"]["fotoPerfil"];?>" alt="">
                    <?php }
                        else{?>
                        <img src="" alt="">
                    <?php }?>
                    <label for="btnfoto" class="btn-foto">Alterar foto de perfil</label>
                    <input id="btnfoto" onchange="fotoperfil()" type="file" accept=".jpg,.jpeg,.png" value="Alterar Foto" hidden>
        </div>
      <div class="form-mdl-campos">
        <label class="form-mdl-lbl">Nome</label>
        <input class="new-type form-mdl-input" type="text" id="nome" name="nomePsi" value="<?php echo $_SESSION["Psi"]["nome"]; ?>" readonly="readonly">
      </div>

      <div class="form-mdl-campos">
        <label class="form-mdl-lbl">CPF</label>
        <input class="new-type form-mdl-input" type="text" id="cpf" name="cpfPsi" value="<?php echo preg_replace(
    '/(\d{3})(\d{3})(\d{3})(\d{2})/',
    '$1.$2.$3-$4',
    $_SESSION["Psi"]["cpf"]); ?>" placeholder="000.000.000-00" maxlength="11" onclick="mascaras()">
      </div>

      <div class="form-mdl-campos">
        <label class="form-mdl-lbl">CRP</label>
        <input class="new-type form-mdl-input" type="text" id="crpPsi" name="crpPsi" value="<?php echo preg_replace(
      '/(\d{2})(\d+)/',
      '$1/$2',
      $_SESSION["Psi"]["crp"]); ?>" placeholder="000.000.000-00" maxlength="11" onclick="mascaras()">
      </div>

      <div class="form-mdl-campos">
        <label for="nascimento">Data de Nascimento</label>
        <input class="new-type form-mdl-input" type="date" id="nascimento" name="dataNascPsi" value="<?php echo $_SESSION["Psi"]["datanasc"] ?>" max="2026-12-31">
      </div>

      <div class="form-mdl-campos">
        <label class="form-mdl-lbl" for="nascimento">Qual o seu gênero?<span style="color: red;"> *</span></label>
        <select class="form-mdl-input" class="form-mdl-input" name='generoPsi' class="form-mdl-lbl">
          <option class="form-mdl-input" value="<?php $_SESSION["Psi"]["genero"];?>" style="display: none;" readonly="readonly"><?php if($_SESSION["Psi"]["genero"] == "M"){echo "Masculino";}elseif($_SESSION["Psi"]["genero"] == "F"){echo "Feminino";}else{echo"Não informado";};?></option>
          <option class="form-mdl-input" value="Mulher">Mulher</option>
          <option class="form-mdl-input" value="Homem">Homem</option>
          <option class="form-mdl-input" value="Prefiro não dizer">Prefiro não dizer</option>
        </select>
      </div>

      <div class="form-mdl-campos">
        <label for="email">Email</label>
        <input class="new-type form-mdl-input" type="email" id="email" name="emailPsi" value="<?php echo $_SESSION["Psi"]["email"]; ?>" >
      </div>

      <div class="form-mdl-campos">
        <label for="telefone">Telefone</label>
        <input class="new-type form-mdl-input" onclick="mascaras()" type="tel" id="fone" name="fonePsi" value="<?php echo preg_replace(
                                            '/(\d{2})(\d{5})(\d{4})/',
                                            '($1) $2-$3', $_SESSION["Psi"]["telefone"]); ?>">
      </div>

      <button class="form-mdl-btn"  type="submit">Alterar</button>
      <a href="perfilAluno.php" class="form-mdl-btn" style="text-decoration: none; text-align: center; justify-content: center;">Voltar</a>
    </form>
  </div>
</body>
</html>