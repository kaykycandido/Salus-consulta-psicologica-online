<?php

        session_start();

      if(empty($_SESSION["aluno"]["nomeAluno"])){

        header("location:..\loginUsu\loginAluno.php");
        exit;
        
      }
        
       if(empty($_SESSION["idHorario"])){
            exit(header("location:perfilPsi.php"));
        }

         try{
                include "..\connBanco\conexao.php";

                $pdo=conectar();

                $sql = "select * from ".$tblHorarios."
                        WHERE idPsi=:v1 and idHorario=:v2";

                        $resultado = $pdo->prepare($sql);

                        $resultado->bindValue(":v1",$_SESSION["perfilPsi"]["idPsicologo"]);
                        $resultado->bindValue(":v2",$_SESSION["idHorario"]);
                        $resultado->execute();

                        $horarios =
                        $resultado->fetch(PDO::FETCH_ASSOC);

            }catch(Exception $erro){

                        echo "ATENÇÃO, erro na consulta: ".
                        $erro->getMessage();

            }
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

  <title>Salus - Confirme sua consulta</title>
</head>
<body class="form-mdl-body">
  <style>
    
    .form-modelo{
      max-width: 470px;
      
    }
    h2{
      margin-top: 0%;
    }
    #dataEhora{
      gap: 5px;
    }
    #btnAgendar{
      display: flex;
    padding: 14px 14px;
    }

    a{text-decoration: none;
    
    #btnCancelar{
        display: flex;
        padding: 13px 16px;
        font-size: 16px;
        border: none;
        color: #fff;
        border-radius: 10px;
        cursor: pointer;
        text-align: center;
        justify-content: center;
        text-decoration: none;
        background: red; }      
        
    }
    #divBtn{
        display: flex;
        width: 100%;
        gap: 40px;
        align-items: center;
        justify-content: center;
    }
    #msgAgendamento{
      position: absolute;
      display: none;
      flex-direction: column;
      top: 33%;
      left: 40%;
      background-color: #f8faf8;
      width: 320px;
      height: 250px;
      padding: 4px;
      border-radius: 10px;
      box-shadow: 0 5px 16px rgba(0, 0, 0, 0.182);
      justify-content: center;
      align-items: center;
      text-align: center;

      h2{
        color: #00686C;
        margin: 0;
      }
    }
  </style>
  <div class="form-modelo">
    
    <div id="msgAgendamento">
      <h2 id="msgOk"></h2>
      <label id="submsg" class="form-mdl-lbl">Organize seus horários para não <br> perder suas consultas!</label>
    </div>
    <form>
      <h2>Confirme seu agendamento</h2>

      <div class="form-mdl-campos">
        <label class="form-mdl-lbl" for="Psi">Psicólogo(a)</label>
        <input class="form-mdl-input" type="text" id="Psi" value="<?=$_SESSION["perfilPsi"]["nome"];?>" maxlength="11" readonly='readonly'>

        <input type="hidden" id="idP" name="idP" value="<?=$_SESSION["perfilPsi"]["idPsicologo"];?>">
      </div>

      <div class="form-mdl-campos">
        <label class="form-mdl-lbl" for="DataHora">Aluno</label>
        <input class="form-mdl-input" type="text" id="DataHora" value="<?php echo $_SESSION["aluno"]["nomeAluno"]." ".$_SESSION["aluno"]["sobrenome"];?>" name="" readonly='readonly'>

        <input type="hidden" id="idAl" value="<?=$_SESSION["aluno"]["idAluno"];?>">
      </div>

      <div id="dataEhora" class="form-mdl-campos">
        <label class="form-mdl-lbl" for="DataHora">Data e hora</label>
        <input class="form-mdl-input" type="text" id="DataHora" value="<?php echo date('d/m',strtotime($horarios["datasDisponiveis"]));?>" name="" readonly='readonly'>
        <input class="form-mdl-input" type="text" id="DataHora" value="<?php echo date('H:i',strtotime($horarios["hDisponiveis"]));?>" name="" readonly='readonly'>
        
        <input type="hidden" id="idH" name="idH" value="<?= $horarios["idHorario"];?>">
      </div>

      <label for="lembrete">
    <input type="checkbox" name="" id="lembrete">Aceito receber lembrete da consulta</label>

      <div id="divBtn">
        <a href="perfilPsi.php" disabled><input type="button" id="btnCancelar" value="Cancelar"></a>
        <input type="button" id="btnAgendar" class="form-mdl-btn" onclick="marcarConsulta()" value="Confirmar">
    </div>
    
    </form>
  </div>

</body>
</html>