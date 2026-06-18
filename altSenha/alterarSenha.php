<?php
        //var_dump($_POST);
    if($_POST){
        session_start();

           // NOVA SENHA
            $Novasenha = filter_input(
                INPUT_POST,
                "novaSenha",
                FILTER_SANITIZE_SPECIAL_CHARS
            );

            // CONFIRMAÇÃO DA SENHA
            $confsenha = filter_input(
                INPUT_POST,
                "confSenha",
                FILTER_SANITIZE_SPECIAL_CHARS
            );

                if($Novasenha != $confsenha){
                    echo"senhas não coincidem!";
                    exit;
                }
                
            $senhaCript = password_hash($Novasenha, PASSWORD_DEFAULT);
                if(isset($_SESSION["user"])){

                    try{
                    include "..\connBanco\conexao.php";
                
                    $pdo=conectar();

                    $sql = "update ".$tblPsi.
                    " set senha= :Novasenha where senha= :senhaAtual and cpf= :cpf;";

                    $update = $pdo->prepare($sql);
                    $update->bindValue(":Novasenha",$senhaCript);
                    $update->bindValue(":senhaAtual",$_SESSION['senha']);
                    $update->bindValue(":cpf",$_SESSION['cpf']);
                    $update->execute();
                    echo"<br>ATENÇÂO - SENHA ALTERADA";
                    session_destroy();
                    header("location:senhaAlterada.html");
                }
                catch(Exception $erro){
                    echo "ATENÇÃO - ERRO NO UPDATE: " . $erro->getMessage();
                    die;
	            }

                }else{
                    try{
                    include "..\connBanco\conexao.php";
                
                    $pdo=conectar();

                    $sql = "update ".$tblAluno.
                    " set senha= :Novasenha where senha= :senhaAtual and cpf= :cpf;";

                    $update = $pdo->prepare($sql);
                    $update->bindValue(":Novasenha",$senhaCript);
                    $update->bindValue(":senhaAtual",$_SESSION['senha']);
                    $update->bindValue(":cpf",$_SESSION['cpf']);
                    $update->execute();
                    echo"<br>ATENÇÂO - SENHA ALTERADA";
                    session_destroy();
                    header("location:senhaAlterada.html");
                }
                catch(Exception $erro){
                    echo "ATENÇÃO - ERRO NO UPDATE: " . $erro->getMessage();
                    die;
	            }
                }
    }
                
?>