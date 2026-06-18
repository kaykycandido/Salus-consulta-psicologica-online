<?php
if($_POST){
  include "..\connBanco\conexao.php";
try {

    // Dados recebidos do Ajax
    $idPsi = $_POST['idPsi'];
    $idHor = $_POST['idHor'];
    $idAluno = $_POST['idAluno'];
    $sttsConsulta = "P";
        /*exit(json_encode("Dados: ".$idPsi." ".$idHor." ".$idAluno, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));*/
    // Inserir consulta
    $sql = "insert into ".$tblConsulta."(idAluno,idPsicologo,idHorario,sttsConsulta) values(:v1,:v2,:v3,:v4);";

    $pdo=conectar();
    $inserção=$pdo->prepare($sql);

    $inserção->bindValue(':v1', $idAluno);
    $inserção->bindValue(':v2', $idPsi);
    $inserção->bindValue(':v3', $idHor);
    $inserção->bindValue(':v4', $sttsConsulta);

    $inserção->execute();

    // Verifica se inseriu
    if($inserção->rowCount() > 0)
    {
        // Atualiza o horário para Agendado
        $sqlUpdate = "
            UPDATE ".$tblHorarios."
            SET sttsHorario = 'A'
            WHERE idHorario = :idHor
        ";

        $Update = $pdo->prepare($sqlUpdate);
        $Update->bindvalue(':idHor', $idHor);
        $Update->execute();

        session_start();
        $_SESSION["msgToast"] = "Consulta agendada!";

        exit(json_encode($_SESSION["msgToast"], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));
    }
    /*else
    {
        $conn->rollBack();

        echo json_encode();
    }*/

    }catch(Exception $erro){
        exit(json_encode("ATENCÂO - erro na inclusão ".$erro -> getmessage(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));
    }
}else{
        header("location:perfilPsi.php");
    }
?>