<?php
if($_POST){
	session_start();

	include "..\connBanco\conexao.php";

    // NOME
    $nome = filter_input(
        INPUT_POST,
        "nomePsi",
        FILTER_SANITIZE_SPECIAL_CHARS
    );

    // CPF
    $cpf = filter_input(
        INPUT_POST,
        'cpfPsi',
        FILTER_SANITIZE_NUMBER_INT
    );

    // Remove tudo que não for número
    $cpfStz = preg_replace('/[^0-9]/', '', $cpf);


    $crp = filter_input(
        INPUT_POST,
        'crpPsi',
        FILTER_SANITIZE_NUMBER_INT
    );

    // Remove tudo que não for número
    $crpStz = preg_replace('/[^0-9]/', '', $crp);

    // DATA NASCIMENTO
    $dataNasc = filter_input(
        INPUT_POST,
        'dataNascPsi',
        FILTER_SANITIZE_SPECIAL_CHARS
    );

    // TELEFONE
    $fone = filter_input(
        INPUT_POST,
        'fonePsi',
        FILTER_SANITIZE_NUMBER_INT
    );

    // Remove tudo que não for número
    $foneStz = preg_replace('/[^0-9]/', '', $fone);
    
    // EMAIL
    $email = filter_input(
        INPUT_POST,
        'emailPsi',
        FILTER_VALIDATE_EMAIL
    );


// GÊNERO

    $genero= $_POST["generoPsi"];

    if($genero == "Mulher"){
        $genero = "F";
    }

    if($genero == "Homem"){
        $genero = "M";
    }

    if($genero== "Prefiro não dizer"){
        $genero = "Não informado";
    }
    if(empty($genero)){
        $genero = $_SESSION['Psi']['genero'];
    }


	// Inclusão de dados ---------------------------------------------      
    

	try{
        $pdo=conectar();

		//Preparação e inserção(Parametro nomeado)
		$sql = $pdo->prepare("
            UPDATE ".$tblPsi." SET
                nome = :c1,
                cpf = :c2,
                crp = :c3,
                dataNasc = :c4,
                genero = :c5,
                email = :c6,
                telefone = :c7
            WHERE idPsicologo = :id
            ");

		$sql->bindValue(":c1", $nome);
		$sql->bindValue(":c2", $cpfStz);
		$sql->bindValue(":c3", $crpStz);
		$sql->bindValue(":c4", $dataNasc);
		$sql->bindValue(":c5", $genero); 
		$sql->bindValue(":c6", $email);
		$sql->bindValue(":c7", $foneStz);
        $sql->bindValue(':id',$_SESSION['Psi']['idPsicologo']);
		$sql->execute();

        if($sql->rowCount()>0){
            
            $pdo=conectar();

                $sql = "select * from ".$tblPsi.
                " where idPsicologo=:id";

                $resultado = $pdo->prepare($sql);
                $resultado->bindValue(":id",$_SESSION['Psi']['idPsicologo']);
                $resultado->execute();

                $dados = $resultado->fetch(PDO::FETCH_ASSOC);

                unset($_SESSION['Psi']);
                $_SESSION['Psi'] = $dados;

                header("location:perfilPsicologo.php");
        }
		
	}
	catch (Exception $erro){
		echo "ATENÇÃO, erro na inclusão: ". 
			$erro->getmessage();
	}
}else{
    
}
?>