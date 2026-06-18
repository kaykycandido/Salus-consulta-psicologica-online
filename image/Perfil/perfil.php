<?php
// OU ($_POST)
session_start();
if($_SERVER ["REQUEST_METHOD"] == "POST"){
        
            /*ERRO RECEBIDO - Tentando tratar um array como string., sempre que for trabalhar com varios arquivos, é preciso indicar o indice que será analisado */
            $nome = $_FILES["arq"]["name"];//Indice inicial [0]
            $tipo = $_FILES["arq"]["type"];
            $size = $_FILES["arq"]["size"];
            $temp = $_FILES["arq"]["tmp_name"];
            $erro = $_FILES["arq"]["error"];

            $aluno = '/alunos';
            $psi = '/psicologos';
            //Para impedir a mensagem de erro do radio deve captar o valor dentro do ifelse, assim criando a variavel e definindo o valor impedindo a mensagem de erro;

        // ERRO 4 = Nenhum documento selecionado
        // ERRO 4 = Nenhum documento selecionado e atribuindo um valor para substituir o número do erro
        if($erro == 4){      
            
            exit(json_encode("Selecione um documento",JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));
            
        }
        else{
            if($erro == 0){


            if(isset($_SESSION['aluno'])){
                move_uploaded_file($temp,__DIR__.$aluno.'/'.$nome);

                if(file_exists(__DIR__.$aluno.'/'.$nome)){

                include "..\..\connBanco\conexao.php";
                        
                    $pdo=conectar();
                    $sql= "update ".$tblAluno." set fotoPerfil='../image/Perfil".$aluno.'/'.$nome."' where idAluno=:v1;";
                    
                    $inserção = $pdo->prepare($sql);
                    $inserção->bindValue(":v1", $_SESSION['aluno']['idAluno']);
                    $inserção->execute();
                    if($inserção->rowCount()>0){
                        exit(json_encode("Imagem salva",JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));
                    }}
                }
                else{
                    move_uploaded_file($temp,__DIR__.$psi.'/'.$nome);

                    if(file_exists(__DIR__.$psi.'/'.$nome)){
                        

                        include "..\..\connBanco\conexao.php";
                        
                        $pdo=conectar();
                        $sql= "update ".$tblPsi." set fotoPerfil='../image/Perfil".$psi.'/'.$nome."' where idpsicologo=:v1;";
                        
                        $inserção = $pdo->prepare($sql);
                        $inserção->bindValue(":v1", $_SESSION['Psi']['idPsicologo']);
                        $inserção->execute();
                        if($inserção->rowCount()>0){
                            exit(json_encode("Imagem salva",JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));
                        }}    
            }}
    }
}
else{

    }    
?>