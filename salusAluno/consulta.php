<?php
    session_start();
    include "..\connBanco\conexao.php";

if($_POST){

    if(isset($_POST["idConsulta"])){
        $idConsulta = $_POST["idConsulta"];
    }
    if(isset($_POST["idCancelar"])){
         $idCancelar = $_POST["idCancelar"];
    }
    
   


    if(!empty($idConsulta))
    
                try{

                    $pdo = conectar();

                    $sql = "
                        UPDATE Consulta
                        SET sttsConsulta = :status
                        WHERE idConsulta = :idConsulta
                    ";

                    $resultado = $pdo->prepare($sql);

                    $resultado->bindValue(
                        ":status",
                        "CF"
                    );

                    $resultado->bindValue(
                        ":idConsulta",
                        $idConsulta
                    );

                    $resultado->execute();

                    if($resultado->rowCount() > 0){

                        exit(json_encode("Confirmada",JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));

                    }

                }catch(Exception $erro){

                    exit(json_encode("ATENCÂO - erro na inclusão ".$erro -> getmessage(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));

                }
                
                if(!empty($idCancelar)){
                try{

                        $pdo = conectar();

                        $sql = "
                            UPDATE Consulta
                            SET sttsConsulta = :status
                            WHERE idConsulta = :idConsulta
                        ";

                        $resultado = $pdo->prepare($sql);

                        $resultado->bindValue(
                            ":status",
                            "CL"
                        );

                        $resultado->bindValue(
                            ":idConsulta",
                            $idCancelar
                        );

                        $resultado->execute();

                        if($resultado->rowCount() > 0){

                            $pdo = conectar();

                                    $sql = "
                                        UPDATE h
                                        SET h.sttsHorario = 'D'
                                        FROM Horarios h
                                        INNER JOIN Consulta c
                                            ON h.idHorario = c.idHorario
                                        WHERE c.idConsulta = :idConsulta
                                        AND h.sttsHorario = 'A';
                                    ";

                                    $resultado = $pdo->prepare($sql);

                                    $resultado->bindValue(
                                        ":idConsulta",
                                        $idCancelar
                                    );

                                    $resultado->execute();
                                    /////////////////////////////////////////////////////////////////
                                    if($resultado->rowCount()>0){
                                        $sql = "select a.email as emailAluno, p.email as emailPsi from ".$tblConsulta." c INNER JOIN Aluno a ON a.idAluno = c.idAluno INNER JOIN Psicologo p ON p.idPsicologo = c.idPsicologo where idConsulta=:id";

                                        $resultado = $pdo->prepare($sql);
                                        $resultado->bindValue(
                                        ":id",
                                        $idCancelar
                                        );

                                        $resultado->execute();

                                        $nomes = $resultado->fetch(PDO::FETCH_ASSOC);

                                        include  '..\emailphp\emailCancelamento.php';

                                        $mail->send();
                                        
                                        exit(json_encode("Cancelada",JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));
                                    }

                        }

                    }catch(Exception $erro){

                        exit(json_encode("ATENCÂO - erro na inclusão ".$erro -> getmessage(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));

                    }
    }

}else{

    

}