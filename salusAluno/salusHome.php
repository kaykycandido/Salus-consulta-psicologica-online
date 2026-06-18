<?php

    session_start();
    if(empty($_SESSION["aluno"]["nomeAluno"])){

        header("location:..\loginUsu\loginAluno.php");
        exit;
        
    }
    if($_SESSION["aluno"]["nomeAluno"] == 1){
            $_SESSION["aluno"]["nomeAluno"] = "Administrador";
    }

   if($_SESSION["aluno"]["nomeAluno"] =="Administrador"){
       $consultas = "Sem consultas";
    }
    else{    
        // CONSULTAS -------------------------
        include "..\connBanco\conexao.php";

        try{
                
            $pdo=conectar();

            $sql = "select TOP 1 c.*, h.datasDisponiveis from ".$tblConsulta." c INNER JOIN Horarios h ON c.idHorario=h.idHorario where idAluno=:v1 and sttsConsulta='P' OR sttsConsulta='CF' and datasDisponiveis >=GETDATE() ORDER BY datasDisponiveis ASC;";

            $resultado = $pdo->prepare($sql);
            $resultado -> bindValue(":v1",$_SESSION["aluno"]["idAluno"]);
            $resultado->execute();

            $consultas = $resultado->fetch(PDO::FETCH_ASSOC);
        }catch(Exception $erro){
            echo "ATENÇÃO, erro na consulta: " . 
                $erro->getmessage();
            };
    }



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
        #pxConsulta{
            color: #39BA4B;
            margin: 0;
        }
        #ddConsulta{
           text-align: center;
           align-items: center;
           color: #1e293b;
        }

        @media (max-width:992px){

            .camposInfors{
                width:100%;
            }

        }

        @media (max-width:768px){

            .camposInfors{
                width:100%;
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
        <section id="sec-1"> 
                
                <div id="div-infor" class="div-1">
                    <div id="infor-usu">
                        <h2>Olá, <?php if(isset($_SESSION['aluno']['nomeSocial'])){
                                            if($_SESSION['aluno']['nomeSocial'] == "Não informado"){
                                                echo $_SESSION['aluno']['nomeAluno'];
                                            }else{
                                                 echo $_SESSION['aluno']['nomeSocial'];
                                            }
                                        }else{
                                            echo $_SESSION['aluno']['nomeAluno'];}?><span style="margin: 0px;">💚</span></h2>
                    </div>

                    <div id="divConsulta">
                        <?php 
                            if($consultas == "Sem consultas" || $consultas == false){
                            echo"<div id=''>
                                    <p id='semconsultas'>Você não possui<br>consultas agendadas!</p>
                                    <button id='btn-agendar'><a href='salusPsicologos.php'>Agende sua consulta</a></button>
                                </div>";
                            }
                        else{
                                $pdo=conectar();

                                $sql1 = "select nome from ".$tblPsi." where idPsicologo=:v1;";
                                $sql2 = "select datasDisponiveis,hDisponiveis from ".$tblHorarios." where idPsi=:v1 and idHorario=:v2;";

                                $resultadoPsi = $pdo->prepare($sql1);
                                $resultadoPsi->bindValue(":v1",$consultas["idPsicologo"]);
                                $resultadoPsi->execute();
                                $psi = $resultadoPsi->fetch(PDO::FETCH_ASSOC);
                                
                                $resultadoHr = $pdo->prepare($sql2);
                                $resultadoHr->bindValue(":v1",$consultas["idPsicologo"]);
                                $resultadoHr->bindValue(":v2",$consultas["idHorario"]);
                                $resultadoHr->execute();

                                $dth= $resultadoHr->fetch(PDO::FETCH_ASSOC);

                                // Formata apenas o dia e o mês
                                $diaMes = date("d/m", strtotime($dth["datasDisponiveis"]));

                                // Formata apenas a hora e o minuto
                                $hora = date("H:i", strtotime($dth["hDisponiveis"]));

                                // Mostra os valores

                                echo "<div id='proxConsulta'>
                                        <h3 id='pxConsulta'>Próxima consulta:</h3>
                                        <p>Psicológo(a): ".$psi["nome"]."</p> 
                                        <p> Data e hora: ".$diaMes." às ".$hora."</p>
                                    </div>
                                    <div id='verMaisConsulta'>
                                        <button id='btn-agendar'><a href='salusAgendamentos.php'>Ver informações</a></button>
                                    </div>";
                            }                  
                        ?> 
                   </div>
                </div>
                <div id="div-rel" class="div-1">
                    <div>
                        <span style="color: #39BA4B;">Hora: </span>
                        <span id="relogio"></span>
                    </div>
                    <div>
                        <span style="color: #39BA4B;">Data: </span>
                        <span id="data"></span>
                    </div>
                </div>

             
        </section>

        <section id="sec-consulta" class="div-1">
            <p>Conheça nosso app e tenha ainda mais vantagens <button id='btn-agendar'> Baixar app</button></p>
            
        </section>
            
        </div>
        
    </div>
<script>
    
</script>
</body>
</html>