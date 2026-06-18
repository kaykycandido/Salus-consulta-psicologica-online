<?php

    session_start();
    
    if(empty($_SESSION["Psi"])){

        header("location:..\loginUsu\loginPsi.php");
        exit;
        
    }
   

  
     if($_SESSION["Psi"]["nome"] == 1){
            $_SESSION["Psi"]["nome"] = "Administrador";
    }else{    
        // CONSULTAS -------------------------
        include "..\connBanco\conexao.php";

        try{
                
            $pdo=conectar();

            $sql = "select * from ".$tblConsulta." where idPsicologo=:v1 and sttsConsulta='CF' OR sttsConsulta='P';";

            $resultado = $pdo->prepare($sql);
            $resultado -> bindValue(":v1",$_SESSION["Psi"]["idPsicologo"]);
            $resultado->execute();

            $consultas = $resultado->fetch(PDO::FETCH_ASSOC);
        }catch(Exception $erro){
            echo "ATENÇÃO, erro na consulta: " . 
                $erro->getmessage();}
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
        #divConsulta{
            margin-top: 0;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        #pxConsulta{
            color: #1e293b;;
            margin: 6px;
            margin-top: 0;
        }
        #ddConsulta{
           text-align: center;
           align-items: center;
           color: #1e293b;
        }
        #divbtn{
            display: flex;
            justify-content: flex-end;
            padding-right: 10px;
            padding-bottom: 6px;
        }
        .divHistorico{
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            width: 160px;
            height: 94%;
            padding: 6px;
            border-radius: 14px;
            gap: 4px;
            background-color: #f5f7fa;
            

            h3{
                margin: 0;
                color: #1e293b;
            }
            p{
                margin: 0;
            }
        }
        #msgFoto{
            display: flex;
            flex-direction: column;
            padding: 6px;
            padding-left: 8px;
            padding-bottom: 8px;
            margin: 5px;
            margin-top: 0;
            background-color: #39BA4B;
            font-size: 14px;
            color: #f5f7fa;
            border-radius: 6px;
            width: 92%;
            height: 70px;
            gap: 5px;
        }

        @media (max-width:992px){

    .divHistorico{
        width:100%;
    }

    .camposInfors{
        width:100%;
    }

}

@media (max-width:768px){

    .divHistorico{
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

        <img
            src="<?= $_SESSION["Psi"]["fotoPerfil"]; ?>"
            class="perfilUsuario"
            onclick="logOff()"

        >

        <div>
            <p id="nomeLogoff">
                <?= $_SESSION["Psi"]["nome"]; ?>
            </p>
        </div>

    </div>

    <div>
        <?php if(empty($_SESSION['Psi']['fotoPerfil'])){?>
        <p id="msgFoto">
            <span>Você não possui foto de perfil! </span><span>Adicione para transmitir mais confiança aos alunos.</span>
        </p>
        <?php }?>
        
        <p class="camposInfors">

            <?php

            if(!empty($_SESSION["Psi"]["datanasc"])){

                $idade = date_diff(
                    date_create($_SESSION["Psi"]["datanasc"]),
                    date_create("today")
                )->y;

                echo "📅 ".$idade." anos";
            }

            ?>

        </p>

        <p class="camposInfors">

            🪪 CRP:
            <?=  substr($_SESSION["Psi"]["crp"], 0, 2) . "/" . substr($_SESSION["Psi"]["crp"], 2) ?>

        </p>

        <p class="camposInfors">

            <?php

            $telefone = preg_replace(
                '/[^0-9]/',
                '',
                $_SESSION["Psi"]["telefone"]
            );

            if(strlen($telefone) == 11){

                $telefone = preg_replace(
                    '/(\d{2})(\d{5})(\d{4})/',
                    '($1) $2-$3',
                    $telefone
                );

            }

            echo "📞 ".$telefone;
            echo "<br><br>✉ ".$_SESSION["Psi"]["email"];

            ?>

        </p>

        <p class="camposInfors">

            <?php if($_SESSION["Psi"]["statusPsi"] == "A"){ ?>

                🟢 Conta ativa

            <?php }else{ ?>

                🔴 Conta inativa

            <?php } ?>

        </p>

        <p class="camposInfors">

            <?php

            $pdo = conectar();

            $sql = "
            SELECT COUNT(*) AS total
            FROM ".$tblConsulta."
            WHERE idPsicologo = :id
            AND sttsConsulta = 'CC'
            ";

            $resultado = $pdo->prepare($sql);

            $resultado->bindValue(
                ":id",
                $_SESSION["Psi"]["idPsicologo"]
            );

            $resultado->execute();

            $nConsultas = $resultado->fetch(PDO::FETCH_ASSOC);

            echo $nConsultas["total"]." consultas concluídas";

            ?>

        </p>

    </div>

    <a href="perfilPsicologo.php">
        <button type="button" id="btn-perfil">
            Ver Perfil
        </button>
    </a>

    <form action="deslogar.php" method="post">
        <button type="submit" id="btn-logOff">
            Desconectar
        </button>
    </form>

</section>
        <nav id="menu">
            <ul id="opc-menu">
                <li>
                    <a href="salusHome.php">Inicio</a>
                </li>
                <li>
                    <a href="salusConsultas.php">Consultas</a>
                </li>
                <li>
                    <img  src="../image/perfilAluno.png" onclick="logOff()" alt="" 
                    style='height: 50px; width: 50px;'>
                </li>
            </ul>
        </nav>
                <!--DIV INFORMAÇÔES DO USUÀRIO-->
        <section id="sec-1"> 
                
                <div id="div-inforPsi" class="div-1">
                    <div id="infor-usu">
                        <h2>Olá, <?php 
                        echo $_SESSION["Psi"]["nome"];?><span style="margin: 0px;">💚</span></h2>
                    </div>

                    <?php
                                $pdo=conectar();

                                $sql ="SELECT

                                    COUNT(CASE WHEN sttsConsulta = 'CF' or sttsConsulta = 'P' THEN 1 END) AS consultasConcluidas,

                                    COUNT(CASE WHEN sttsConsulta = 'CL' THEN 1 END) AS consultasCanceladas,

                                    COUNT(CASE WHEN linkConsulta IS NULL and sttsConsulta = 'CF' or sttsConsulta = 'P' THEN 1 END) AS consultasSemLink

                                    FROM ".$tblConsulta."
                                    WHERE idPsicologo = :id
                                    ";
                                
                                $resultado = $pdo->prepare($sql);
                                $resultado->bindValue(":id",$_SESSION['Psi']['idPsicologo']);
                                $resultado->execute();

                                $consultasPsi= $resultado->fetch(PDO::FETCH_ASSOC);

                                /*
                                if($consultasPsi["consultas"]>1){
                                echo "<p id='pxConsulta'>Você possui ".$consultasPsi["consultas"]."<br> consultas agendadas</p>";}else{
                                echo "<p id='pxConsulta'>Você possui ".$consultasPsi["consultas"]."<br>consulta agendada</p>";} 
                                echo"";*/                             
                            ?>
                <div id="div-relB">

                <span style="color: #39BA4B;">Hora: </span>
                <span id="relogio"></span>
                <span style="color: #39BA4B;">Data: </span>
                <span id="data"></span>
                
                </div>
                </div>

                

             
        </section>
        
            <div id="historico">
                <h2><img style="width: 25px; height: 25px;" src="../image/calendario.png">Resumo semanal</h2>
                <div id="ogHistorico">
                    <div class="divHistorico">
                        <img src="../image/atendimento-ao-cliente.png" style="width: 80px;height: 80px;">
                        <p><?= $consultasPsi['consultasConcluidas']?> atendimentos</p>
                    </div>
                    <div class="divHistorico">
                        <img src="../image/link-quebrado.png" style="width: 80px;height: 80px;">
                        <p><?= $consultasPsi['consultasSemLink']?> link pendente</p>
                    </div>
                    <div class="divHistorico">
                        <img src="../image/botao-x.png" style="width: 80px;height: 80px;">
                        <p><?= $consultasPsi['consultasCanceladas']?> cancelamento</p>
                    </div>
                </div>                    
                    <div id="divbtn"><button id='btn-agendar'><a href='salusConsultas.php'>Ver informações</a></button></div>
                <div >
                </div>
            </div>
        </div>
        
    </div>

    
</body>
</html>