<?php
//echo"FUNCIONOU";

function conectar() {
	
	$local_server = "DESKTOP-S3I2REQ";
	$usuario_server = "sa";
	$senha_server = "12345";
	$banco_de_dados = "SALUS";
	
	try{
		/*PERMISSÂO DE CONFIANÇA NA FONTE*/
		$pdo = new PDO("sqlsrv:server=$local_server;database=$banco_de_dados;Encrypt=true;TrustServerCertificate=true",$usuario_server,$senha_server);
		return $pdo;
	}
	catch(Exception $erro){
		   echo "ATENÇÃO - ERRO NA CONEXÃO: " . $erro->getMessage();
		   die;
	}
}

//TABELAS BANCO SALUS
$tblEscola = "Escola";
$tblAluno = "Aluno";
$tblPsi = "Psicologo";
$tblHorarios= "Horarios";
$tblConsulta = "Consulta";
/*-------------------------*/
?>