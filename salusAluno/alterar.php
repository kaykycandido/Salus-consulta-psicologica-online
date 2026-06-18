<?php
if($_POST){
	session_start();

	include "..\connBanco\conexao.php";

    // NOME
    $nome = filter_input(
        INPUT_POST,
        "ConfNomeAluno",
        FILTER_SANITIZE_SPECIAL_CHARS
    );

    // SOBRENOME
    $sobrenome = filter_input(
        INPUT_POST,
        "ConfSobrenomeAluno",
        FILTER_SANITIZE_SPECIAL_CHARS
    );

    // NOME SOCIAL
    if(empty($_POST["ConfNSocial"])){

        $nSocial = "Não informado";

    }else{

        $nSocial = filter_input(
            INPUT_POST,
            "ConfNSocial",
            FILTER_SANITIZE_SPECIAL_CHARS
        );

    }

    // CPF
    $cpf = filter_input(
        INPUT_POST,
        'ConfCpf',
        FILTER_SANITIZE_NUMBER_INT
    );

    // Remove tudo que não for número
    $cpfStz = preg_replace('/[^0-9]/', '', $cpf);

    // DATA NASCIMENTO
    $dataNasc = filter_input(
        INPUT_POST,
        'ConfDataNasc',
        FILTER_SANITIZE_SPECIAL_CHARS
    );

    

    // TELEFONE
    $fone = filter_input(
        INPUT_POST,
        'ConfFone',
        FILTER_SANITIZE_NUMBER_INT
    );

    // Remove tudo que não for número
    $foneStz = preg_replace('/[^0-9]/', '', $fone);
    
    // EMAIL
    $email = filter_input(
        INPUT_POST,
        'ConfEmail',
        FILTER_VALIDATE_EMAIL
    );


// GÊNERO

    $generoAluno = $_POST["generoAluno"];

    if($generoAluno == "Mulher"){
        $generoAluno = "F";
    }

    if($generoAluno == "Homem"){
        $generoAluno = "M";
    }

    if($generoAluno == "Prefiro não dizer"){
        $generoAluno = "Não informado";
    }
    if(empty($generoAluno)){
        $generoAluno = $_SESSION['aluno']['genero'];
    }

 // ESCOLA

 if(!empty($_POST["confEscolaAluno"])){
    $nomeEscola = filter_input(
    INPUT_POST,
    'confEscolaAluno',
    FILTER_SANITIZE_SPECIAL_CHARS);
    }


	// Inclusão de dados ---------------------------------------------      
    $pdo=conectar();

    $sql = "select idEscola from ".$tblEscola." where nome = :escola;";

    $resultado = $pdo->prepare($sql);
	$resultado->bindValue(":escola", $nomeEscola);
    $resultado->execute();

    $id = $resultado->fetch(PDO::FETCH_ASSOC);

	$idEscola = intval($id["idEscola"]);

	try{
		//Preparação e inserção(Parametro nomeado)
		$sql = $pdo->prepare("
            UPDATE ".$tblAluno." SET
                idEscola = :c1,
                nomeAluno = :c2,
                sobrenome = :c3,
                nomeSocial = :c4,
                cpf = :c5,
                dataNasc = :c6,
                genero = :c7,
                telefone = :c8,
                email = :c9
            WHERE idAluno = :id
            ");
		
		$sql->bindValue(":c1", $idEscola);
		$sql->bindValue(":c2", $nome);
		$sql->bindValue(":c3", $sobrenome);
		$sql->bindValue(":c4", $nSocial);
		$sql->bindValue(":c5", $cpfStz);
		$sql->bindValue(":c6", $dataNasc);
		$sql->bindValue(":c7", $generoAluno);
		$sql->bindValue(":c8", $foneStz); 
		$sql->bindValue(":c9", $email);
        $sql->bindValue(':id',$_SESSION['aluno']['idAluno']);
		$sql->execute();

        if($sql->rowCount()>0){

            $pdo=conectar();

            $sql = "select * from ".$tblAluno.
                    " where idAluno=:id";

                $resultado = $pdo->prepare($sql);
                $resultado->bindValue(":id",$_SESSION['aluno']['idAluno']);
                $resultado->execute();

                $dados = $resultado->fetch(PDO::FETCH_ASSOC);

                unset($_SESSION['aluno']);
                $_SESSION['aluno'] = $dados;
            header("location:perfilAluno.php");
        }
		
	}
	catch (Exception $erro){
		echo "ATENÇÃO, erro na inclusão: ". 
			$erro->getmessage();
	}
}else{
    
}
?>