<?php
    header("Cache-Control: no-store, no-cache, must-revalidate");
    header("Pragma: no-cache");
    header("Expires: 0");
    
    session_start();

    if(empty($_SESSION["aluno"])){

        header("location:..\loginUsu\loginAluno.php");
        exit;
        
    }

        
    if($_SESSION["aluno"]["nomeAluno"] == 1){
            $_SESSION["aluno"]["nomeAluno"] = "Administrador";
    }


    include "..\connBanco\conexao.php";
                
    $pdo=conectar();

    $sql = "select *,DateDiff(Year,dataNasc,getDate()) as idade from ".$tblPsi." where statusPsi='A';";

    $resultado = $pdo->prepare($sql);
    $resultado->execute();

    $psiTabela = $resultado->fetchAll(PDO::FETCH_ASSOC); 

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../image/salus.png" type="image/x-icon">
    <link rel="stylesheet" href="../css/design.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="../script/jquery-3.7.1.js"></script>
    <script src="../script/jquery_mask.js"></script>
    <script src="../script/script.js" defer></script>

    <title>Salus - Consulta psicológica online</title>
</head>
<body>
    <style>
    #fluxoPerfil{
        display: flex;
        height: 65%;
    }
    #ftPerfil{
        width: 17%;
        height: 100%;
        background-color: green;
        border-radius: 10px;
    }
    #dadosPsi{
        width: 78%;
        height: 90%;
        padding: 1%;

        p{
            margin: 1px;
        }
    }
    #nomePsi{
        font-weight: 700;
    }
    #maisInfors{
        display: flex;
        width: 100%;
        height: 35%;   
    }
    #cttPsi{
        display: flex;
        gap: 15px;
        width: 50%;
        align-items: center;
        justify-content: center;

        p{
            font-size: 11px;
            margin: 0;
            padding: 6px 10px;
            color: #ffffff;
            border: solid 1px #39ba4a;
            background-color: #39ba4a;
            border-radius: 14px;
        }
    }
    #horariosPsi{
        text-align: end;
        width: 50%;
        padding-top: 30px;
    }

#pesquisaPsi{

    width: 40%;
    padding: 12px 15px;
    border: 2px solid #d9d9d9;
    border-radius: 25px;
    font-size: 16px;
    outline: none;
    transition: 0.3s ease;
    margin-bottom: 10px;
}

#pesquisaPsi:focus{
    border-color: #00686C;

    box-shadow: 0 0 10px rgba(74, 144, 226, 0.3);
}

#pesquisaPsi::placeholder{
    color: #999;
}

.psicologos-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
}

@media (max-width:992px){

    .psicologos-grid{
        grid-template-columns:repeat(2,1fr);
    }

}

@media (max-width:768px){

    .psicologos-grid{
        grid-template-columns:1fr;
    }

}
    </style>
    <!-- DELIMITA O ESPAÇO DE CADA DIV-->
    <div id="divInicial">
        <!--DIV DE FUNCIONALIDADES-->
        <div id="divFunc">
            <div id="SalusNome">
                <a href="../salusWeb/index.html" >Salus</a>
            </div>
                <ul>
                    <li>
                        <details>
                            <summary>Consultar psicólogos</summary>
                            <ul class="FuncOcultas">
                                <li class="funcLi">Ver horários</li>
                                <li class="funcLi">Ver Psicólogos</li>
                            </ul>
                        </details>
                    </li>

                    <li>
                        <details>
                            <summary>Minhas consultas</summary>
                            <ul class="FuncOcultas">
                                <li class="funcLi">Ver horários</li>
                                <li class="funcLi">Agendar consulta</li>
                            </ul>
                        </details>
                    </li>
                    <li>
                        <details>
                            <summary>Histórico de consultas</summary>
                            <ul class="FuncOcultas">
                                <li class="funcLi">Horários frequentes</li>
                                <li class="funcLi">Psicólogos frequentes</li>
                            </ul>
                        </details>
                    </li>
            </ul>
    </div>
        
    <div id="divFluxo">
            <section id="Logoff">
                    <div id="infosAluno">
                            <?php ?>
                            <img src="<?= $_SESSION["aluno"]["fotoPerfil"];?>" class="perfilUsuario" onclick="logOff()" alt=''>
                        <div>
                            <p id="nomeLogoff"><?php if(!empty($_SESSION['aluno']['sobrenome'])){
                                            if($_SESSION['aluno']['nomeSocial'] != "Não informado"){
                                                echo $_SESSION['aluno']['nomeSocial']." ".$_SESSION['aluno']['sobrenome'];
                                            }else{
                                                echo $_SESSION['aluno']['nomeAluno']." ".$_SESSION['aluno']['sobrenome'];
                                            }
                                        }else{
                                            echo $_SESSION['aluno']['nomeAluno'];
                                        }
                                ?></p>
                        </div>
                       
                    </div>
                    <div>

                        <p class="camposInfors"><?php
                                if(!empty($_SESSION['aluno']['idAluno'])){  

                                    $pdo=conectar();
                                    //DAR UM NOE AO VALOR RETORNADO
                                    $sql = "select DateDiff(Year,dataNasc,getDate()) AS idade 
                                    from ".$tblAluno." where idAluno=:id;";

                                    $resultado = $pdo->prepare($sql);
                                    $resultado->bindValue(":id",$_SESSION['aluno']['idAluno']);
                                    $resultado->execute();

                                    $idade = $resultado->fetch(PDO::FETCH_ASSOC);
                                
                                    echo "📅 ".$idade['idade']." anos";}else{

                                }
                        ?></p>
                            
                        <p class="camposInfors"><?php
                                if(!empty($_SESSION['aluno']['idAluno'])){    
                                    $pdo=conectar();
                                    $sql = "select nome from ".$tblEscola." where idEscola= :id;";

                                    $resultado = $pdo->prepare($sql);
                                    $resultado->bindValue(":id",$_SESSION['aluno']['idEscola']);
                                    $resultado->execute();

                                    $escola = $resultado->fetch(PDO::FETCH_ASSOC);
                                
                                    echo "🏫 ".$escola['nome'];}else{

                                    }?></p>
                        <p class="camposInfors"><?php
                                if(!empty($_SESSION['aluno']['idEscola'])){                                 

                                        // Telefone vindo do banco sem formatação
                                        $telefone = $_SESSION['aluno']['telefone'];

                                        // Remove qualquer caractere que não seja número
                                        $telefone = preg_replace('/[^0-9]/', '', $telefone);

                                        // Aplica a máscara do telefone
                                        //PADRÂO PROCURADO, GRUPOS/SUBSTITUIÇÂO, VALOR
                                        $telefoneFormatado = preg_replace(
                                            '/(\d{2})(\d{5})(\d{4})/',
                                            '($1) $2-$3',
                                            $telefone
                                        );

                                        // Mostra o telefone formatado
                                    
                                    echo "📞 ".$telefoneFormatado."
                                    <br><br>✉".$_SESSION['aluno']['email'];}
                                    else{

                                    }?>
                        </p>

                        <p class="camposInfors">
                            <?php if($_SESSION['aluno']['statusAln'] == "A"){?>

                            🟢 Conta ativa
                            <?php }?>
                        </p>
                        <p class="camposInfors"><?php  if(!empty($_SESSION['aluno']['idAluno'])){  

                                $pdo=conectar();
                                //DAR UM NOE AO VALOR RETORNADO
                                $sql = "select count(sttsConsulta) as nConsultas from ".$tblConsulta." where idAluno=:id and sttsConsulta='CC';";

                                $resultado = $pdo->prepare($sql);
                                $resultado->bindValue(":id",$_SESSION['aluno']['idAluno']);
                                $resultado->execute();

                                $nConsultas = $resultado->fetch(PDO::FETCH_ASSOC);
                                
                                echo "".$nConsultas['nConsultas']." consultas concluidas";}else{

                                }?>

                            
                        </p>
                    </div>
                    <a href="perfilAluno.php" ><button type="button" id="btn-perfil">Ver Perfil</button></a>
                    <form action="deslogar.php" method="post">
                        <button type="submit" id="btn-logOff">Desconectar</button>
                    </form>
            </section>
        <nav id="menu">

            <ul id="opc-menu">
                <li>
                    <a href="salusHome.php">Inicio</a>
                </li>
                <li>
                    <a href="salusPsicologos.php">Psicólogos</a>
                </li>
                <li>
                    <a href="salusAgendamentos.php">Agendamentos</a>
                </li>
                <li>
                    <img src="../image/perfilAluno1.png" id="perfilMenu" class="perfilUsuario" onclick="logOff()" alt="">                
                </li>
            </ul>
        </nav>
                <!--DIV INFORMAÇÔES DO USUÀRIO-->
        <section id="sec-2"> 
            <input oninput="pesquisaPsi()" type="text" id="pesquisaPsi" placeholder="Pesquisar psicólogo...">
            <div id="divPsi">
                    
                <?php
                if(count($psiTabela)>0){
                        foreach($psiTabela as $indice => $psicologo){

                    echo"<div class='blocoPsi cardPsicologo' >
                            <div id='fluxoPerfil'>"; 
                            
                            if(empty($psicologo["fotoPerfil"])){
                                echo" <img src='../image/perfilNulo.png' id='ftPerfil'>
                                    
                                </img>";}else{
                                 echo" <img src='".$psicologo["fotoPerfil"]."' id='ftPerfil'>
                                    
                                </img>";
                                }

                                echo"

                                <div id='dadosPsi'>";
                                if($psicologo["genero"]=="Masculino"){echo "<p id='nomePsi' class='nomePsicologo'>Dr. ".$psicologo["nome"]."</p>";}
                                else{echo "<p id='nomePsi' class='nomePsicologo'>Dra. ".$psicologo["nome"]."</p>";}
                                
                            echo"<p>CRP ".$psicologo["crp"]."</p>
                            <p>".$psicologo["idade"]." anos</p>
                                </div>
                            </div>

                            <div id='maisInfors'>
                                <div id='cttPsi'>
                                    <p>".preg_replace(
                                            '/(\d{2})(\d{5})(\d{4})/',
                                            '($1) $2-$3',$psicologo["telefone"])."</p>
                                    <p>".$psicologo['email']."</p>
                                </div>

                                <div id='horariosPsi'>
                                <form method='post' action='direcionarPerfil.php'>
                                    <input type='hidden' name='idPsi' value=".$psicologo["idPsicologo"].">
                                    <input type='submit' id='btn-agendar' value='Ver perfil'>
                                </form>
                                </div>
                            </div>
                        
                        </div>";
                        }
                       
                    }else{
                            echo "<h2>Não há psicólogos ativos no momento</h2>";
                        }

                ?>
            </div>
        </section>
    </div>
    </div>
</body>
</html>