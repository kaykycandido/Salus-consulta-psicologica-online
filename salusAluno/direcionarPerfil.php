<?php
if($_POST){

    if(isset($_POST['idHorario'])){
        session_start();
        $idH=$_POST['idHorario'];
       $_SESSION["idHorario"]=$idH;
       header("location:confConsulta.php");
       exit;
    }

    $idPsi=$_POST["idPsi"];

        include "..\connBanco\conexao.php";

        try{
                
            $pdo=conectar();

            $sql = "select *,DateDiff(Year,dataNasc,getDate()) as idade from ".$tblPsi." where idPsicologo=:v1;";

            $resultado = $pdo->prepare($sql);
            $resultado -> bindValue(":v1",$idPsi);
            $resultado->execute();

            $Psicologo = $resultado->fetch(PDO::FETCH_ASSOC);
            if($Psicologo){
                session_start();
                $_SESSION["perfilPsi"]=$Psicologo;
                exit(header("location:perfilPsi.php"));
            }
        }catch(Exception $erro){
            echo "ATENÇÃO, erro na consulta: " . 
                $erro->getmessage();}
                
}
else{
    
}
?>