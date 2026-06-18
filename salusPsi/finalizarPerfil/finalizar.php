<?php
if($_POST){
	session_start();

    // CPF
    $cpf = filter_input(
        INPUT_POST,
        'cpfPsi',
        FILTER_SANITIZE_NUMBER_INT
    );
    // Remove tudo que não for número
    $cpfStz = preg_replace('/[^0-9]/', '', $cpf);

    // DATA NASCIMENTO
    $dataNasc = filter_input(
        INPUT_POST,
        'dataNascPsi',
        FILTER_SANITIZE_SPECIAL_CHARS
    );
    
    $genero=$_POST['generoPsi'];
    // GÊNERO
    if($genero == "Mulher"){
        $genero = "F";
    }

    if($genero == "Homem"){
        $genero = "M";
    }

    if($genero == "Prefiro não dizer"){
        $genero = "Não informado";
    }

    // SENHA
    // CRIPTOGRAFA A SENHA
    $senha = filter_input(
        INPUT_POST,
        'senhaPsi',
        FILTER_SANITIZE_SPECIAL_CHARS
    );
    $senhaCript = password_hash($senha, PASSWORD_DEFAULT);

	// Inclusão de dados ---------------------------------------------
        include "..\..\connBanco\conexao.php";  
        $pdo=conectar();    

	try{
		//Preparação e inserção(Parametro nomeado)
		$sql = $pdo->prepare("UPDATE ".$tblPsi."
                                SET cpf = :c1,
                                    dataNasc = :c2,
                                    genero = :c3,
                                    senha = :c4
                                WHERE email = :email");
		
		$sql->bindValue(":c1", $cpfStz);
		$sql->bindValue(":c2", $dataNasc);
		$sql->bindValue(":c3", $genero);
		$sql->bindValue(":c4", $senhaCript);
		$sql->bindValue(":email", $_SESSION['Psi']['email']);


		$sql->execute();

		//header("location:dadosConcluidos.html");
        if($sql->rowCount()>0){
            header("location:dadosConcluidos.html");
        }
        else{
            echo  $cpfStz. $dataNasc.$genero.$senhaCript.$_SESSION['Psi']['email'];
        }
	}
	catch (Exception $erro){
		echo "ATENÇÃO, erro na inclusão: ". 
			$erro->getmessage();
	}
}else{
    
}
?>