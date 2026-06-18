<?php
     session_start();
    include "..\connBanco\conexao.php";
if($_POST){

    $id = $_POST["idConsulta"];
    $link = $_POST["link"];

    try{

        $pdo = conectar();

        $sql = "
            UPDATE Consulta
                SET linkConsulta=:link
                 WHERE idConsulta=:idConsulta;";

                    $resultado = $pdo->prepare($sql);

                    $resultado->bindValue(
                        ":link",
                        $link
                    );

                    $resultado->bindValue(
                        ":idConsulta",
                        $id
                    );

                    $resultado->execute();

                    if($resultado->rowCount() > 0){

                        exit(json_encode("OK",JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));

                    }

                }catch(Exception $erro){

                    exit(json_encode("ATENCÂO - erro na inclusão ".$erro -> getmessage(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));

                }
}else{

}
?>