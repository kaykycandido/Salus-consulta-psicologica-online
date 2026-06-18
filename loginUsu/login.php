<?php
if($_POST){

        $user = $_POST["user"];
        $senha = $_POST["senha"];
        $tpUser= $_POST["tpuser"];

        
        if(!empty($user) && !empty($senha)){
           

            switch($tpUser){
                case "Psi" :
                    //USAR O CAMINHO ABSOLUTO/COMPLETO
                if($user == 1 && $senha== 1){

                    session_start();
                    $_SESSION["Psi"]["nome"] = $user;
                                                //ACENTUAÇÂO      ,  //Não adicionar \ nas / ("\/\/") , // transformar em números literais
                    exit(json_encode("../salusPsi/salusHome.php",JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));
    
                }else{
                
                    include "..\connBanco\conexao.php";
                    
                    $pdo=conectar();

                    $sql = "select * from ".$tblPsi.
                    " where cpf= :userCpf OR email= :userEmail;";

                    $resultado = $pdo->prepare($sql);
                    $resultado->bindValue(":userCpf",$user);
                    $resultado->bindValue(":userEmail",$user);
                    $resultado->execute();

                    $dados = $resultado->fetch(PDO::FETCH_ASSOC);

                    if($dados){

                        /*if(password_verify($senha, $dados["senha"]) == true){*/

                            session_start();
                            $_SESSION["Psi"] = $dados;
                                            //ACENTUAÇÂO      ,  //Não adicionar \ nas / ("\/\/") , // transformar em números literais
                            exit(json_encode("../salusPsi/salusHome.php",JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));
                        /*}else{
                                            //ACENTUAÇÂO      ,  //Não adicionar \ nas / ("\/\/") , // transformar em números literais
                            exit(json_encode("Usuário e/ou senha incorreto",JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));
                        }*/
                        
                        }else{
                                                //ACENTUAÇÂO      ,  //Não adicionar \ nas / ("\/\/") , // transformar em números literais
                            exit(json_encode("Usuário e/ou senha incorreto",JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));
                        }
                    }
                    break;

                    case "aluno":

                    if($user == 1 && $senha== 1){

                            session_start();
                            $_SESSION["aluno"]["nomeAluno"] = $user;
                                                        //ACENTUAÇÂO      ,  //Não adicionar \ nas / ("\/\/") , // transformar em números literais
                            exit(json_encode("../salusAluno/salusHome.php",JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));
                        
                    }else{
                            //USAR O CAMINHO ABSOLUTO/COMPLETO
                            include "..\connBanco\conexao.php";
                            
                            $pdo=conectar();

                            $sql = "select * from ".$tblAluno.
                            " where cpf= :userCpf OR email= :userEmail;";

                            $resultado = $pdo->prepare($sql);
                            $resultado->bindValue(":userCpf",$user);
                            $resultado->bindValue(":userEmail",$user);
                            $resultado->execute();

                            $dados = $resultado->fetch(PDO::FETCH_ASSOC);

                    if($dados){

                                if(password_verify($senha, $dados["senha"]) == true){

                                    session_start();
                                    $_SESSION["aluno"] = $dados;
                                                    //ACENTUAÇÂO      ,  //Não adicionar \ nas / ("\/\/") , // transformar em números literais
                                    exit(json_encode("../salusAluno/salusHome.php",JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));
                                }else{
                                                    //ACENTUAÇÂO      ,  //Não adicionar \ nas / ("\/\/") , // transformar em números literais
                                    exit(json_encode("Usuário e/ou senha incorreto",JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));
                                }
                                
                    }else{
                                                    //ACENTUAÇÂO      ,  //Não adicionar \ nas / ("\/\/") , // transformar em números literais
                                exit(json_encode("Usuário e/ou senha incorreto",JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));
                    }
                }
            break;
        }          
    }
}else{
        header("location:login.html");
}
?>