<?php
if($_POST){
	session_start();

	include "..\connBanco\conexao.php";

		if(
    !empty($_POST["ConfNomeAluno"]) || 
    !empty($_POST["ConfSobrenomeAluno"]) || 
    !empty($_POST['ConfNSocial']) ||
    !empty($_POST['ConfCpf']) || 
    !empty($_POST['ConfDataNasc']) ||
    !empty($_POST['ConfFone']) ||  
    !empty($_POST['ConfEmail'])
){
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

   

}else{

    exit(header("location:novoUsuPT3.php"));
   
}

// GÊNERO
    if($_SESSION["NovoAluno"]["generoAluno"] == "Mulher"){
        $generoAluno = "F";
    }

    if($_SESSION["NovoAluno"]["generoAluno"] == "Homem"){
        $generoAluno = "M";
    }

    if($_SESSION["NovoAluno"]["generoAluno"] == "Prefiro não dizer"){
        $generoAluno = "Não informado";
    }

 // ESCOLA

 if(!empty($_POST["confEscolaAluno"])){
    $nomeEscola = $_POST["confEscolaAluno"];
 }else{
    $nomeEscola = filter_var(
    $_SESSION["NovoAluno"]["escola"],
    FILTER_SANITIZE_SPECIAL_CHARS);
    }
// SENHA
// CRIPTOGRAFA A SENHA
$senha = filter_var(
    $_SESSION["NovoAluno"]["senha"],
    FILTER_SANITIZE_SPECIAL_CHARS
);

$senhaCript = password_hash($senha, PASSWORD_DEFAULT);

// STATUS
$stts = filter_input(
    INPUT_POST,
    "sttsAluno",
    FILTER_SANITIZE_SPECIAL_CHARS
);

	// Inclusão de dados ---------------------------------------------      
    $pdo=conectar();

    $sql = "select idEscola from ".$tblEscola." where nome = :escola;";

    $resultado = $pdo->prepare($sql);
	$resultado->bindValue(":escola", $nomeEscola);
    $resultado->execute();

    $id = $resultado->fetch(PDO::FETCH_ASSOC);

	$idEscola = intval($id["idEscola"]);
	//echo $cpf."<br>".$fone."<br>".$senhaCript;
	//echo 'VALOR='; var_dump($idEscola);

	try{
		//Preparação e inserção(Parametro nomeado)
		$sql = $pdo->prepare("insert into ".$tblAluno.
			"(idEscola, nomeAluno, sobrenome, nomeSocial, cpf, dataNasc, genero, telefone, email, senha, statusAln) 
			VALUES (:c1, :c2, :c3, :c4,:c5, :c6, :c7, :c8, :c9, :c10, :c11);");
		
		$sql->bindValue(":c1", $idEscola);
		$sql->bindValue(":c2", $nome);
		$sql->bindValue(":c3", $sobrenome);
		$sql->bindValue(":c4", $nSocial);
		$sql->bindValue(":c5", $cpfStz);
		$sql->bindValue(":c6", $dataNasc);
		$sql->bindValue(":c7", $generoAluno);
		$sql->bindValue(":c8", $foneStz); 
		$sql->bindValue(":c9", $email);
		$sql->bindValue(":c10", $senhaCript);
		$sql->bindValue(":c11", $stts);

		$sql->execute();

		header("location:criadoPerfil.html");
	}
	catch (Exception $erro){
		echo "ATENÇÃO, erro na inclusão: ". 
			$erro->getmessage();
	}
}else{
    
}
?>