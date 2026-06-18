<?php

    session_start();
    
    if(empty($_SESSION["Psi"])){

         header("location:..\loginUsu\loginPsi.php");
        exit;
        
    }
    if($_SESSION["Psi"]["nome"] == 1){
            $_SESSION["Psi"]["nome"]  = "Administrador";
    }

    //Consultas
    include "..\connBanco\conexao.php";
                
    $pdo=conectar();

    $sqlConsulta = "
SELECT
    c.idConsulta,
    a.nomeAluno,
    a.sobrenome,
    DATEDIFF(YEAR,a.dataNasc,GETDATE()) AS idade,
    h.hDisponiveis,
    h.datasDisponiveis,
    c.sttsConsulta,duracao,
    c.linkConsulta
FROM ".$tblConsulta." c

INNER JOIN ".$tblAluno." a
    ON a.idAluno = c.idAluno

INNER JOIN ".$tblHorarios." h
    ON h.idHorario = c.idHorario

WHERE c.idPsicologo = :p1 and sttsConsulta='CF' OR sttsConsulta='P'

ORDER BY h.datasDisponiveis ASC ;
";

    $resultado = $pdo->prepare($sqlConsulta);

    $resultado->bindValue(":p1",$_SESSION["Psi"]["idPsicologo"]);
    $resultado->execute();

    $psiConsultas = $resultado->fetchAll(PDO::FETCH_ASSOC);
    /////////////////////////////////////////////////////////////////////
    

    /*
    $sqlHr = "select datasDisponiveis,hDisponiveis from ".$tblHorarios." where idPsi=:v1;";

    
                                
    $resultadoHr = $pdo->prepare($sqlHr);
    $resultadoHr->bindValue(":v1",$psiConsultas["idPsicologo"]);
    //$resultadoHr->bindValue(":v2",$psiConsultas["idHorario"]);
    $resultadoHr->execute();
    $dth= $resultadoHr->fetch(PDO::FETCH_ASSOC);

    // Formata apenas o dia e o mês
    $diaMes = date("d/m", strtotime($dth["datasDisponiveis"]));
    // Formata apenas a hora e o minuto
    $hora = date("H:i", strtotime($dth["hDisponiveis"]));
    */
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
.historico-consultas{
    width:100%;
    height: 90vh;
    background:white;
    border-radius:20px;
    padding:25px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
    box-sizing:border-box;
}

.tituloHistorico{
    margin-bottom:20px;
}

.cabecalhoHistorico{
    display:grid;
    grid-template-columns:1fr 1fr 1fr 1fr 1fr 1fr;
    padding:15px;
    background:#f5f7fa;
    border-radius:12px;
    font-weight:bold;
    color:#374151;
}

.linhaHistorico{
    display:grid;
    grid-template-columns:1fr 1fr 1fr 1fr 1fr 1fr;
    align-items:center;
    padding:15px;
    border: none;
    transition:.3s;
}

.linhaHistorico:hover{
    background:#f9fafb;
}

.linhaVazia{
    padding:15px;
    margin-top:10px;
    border-radius:12px;
    border:1px solid #e5e7eb;
}

.btnSalvarLink{
    padding:10px 18px;
    border:none;
    border-radius:8px;
    background:#39BA4B;
    color:white;
    cursor:pointer;
}

.btnSalvarLink:hover{
    background: #267e32;
}
.btnSalvarLink{
    padding: 10px 18px;

    border: none;
    border-radius: 8px;

    background: #39BA4B;
    color: white;

    font-size: 14px;
    font-weight: 500;

    cursor: pointer;

    transition: .3s;
}

.btnSalvarLink:hover{
    background: #267e32;

}

.btnSalvarLink:active{
    transform: translateY(0);
}
.consultaCard{
    margin-top:15px;
    border:1px solid #e5e7eb;
    border-radius:12px;
    overflow:hidden;
}

.linhaLink{
    display: flex;
    gap: 20px;
    padding:15px;
    background:white;
    border-top:1px solid #e5e7eb;
}

.inputLink{
    flex:1;
    outline-color: #39BA4B;
    padding:10px;
    border:1px solid #d1d5db;
    border-radius:8px;
    max-width: 140px;
}
#link{
    color:  rgb(3, 3, 102);
    cursor: pointer;
    &:hover{
        color: blue;
        
    }
}
.btnCancelar{

    background: #e41313;

    color: white;

    border:none;

    padding:10px 18px;

    border-radius:10px;

    cursor:pointer;

}

@media (max-width:768px){

    .consultaCard{
        flex-direction:column;
    }

    .linhaLink{
        flex-direction:column;
        gap:10px;
    }

    .inputLink{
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
            alt=""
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
            <?= substr($_SESSION["Psi"]["crp"], 0, 2) . "/" . substr($_SESSION["Psi"]["crp"], 2) ?>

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
           <div id="divPsi">

<div class="historico-consultas">

    <div class="tituloHistorico">
        <h2>Próximos atendimentos</h2>
    </div>

    <?php if(!empty($psiConsultas)){ ?>

    <div class="cabecalhoHistorico">
        <div>Aluno</div>
        <div>Idade</div>
        <div>Data</div>
        <div>Hora</div>
        <div>Consulta</div>
    </div>

<?php foreach($psiConsultas as $consulta){ ?>

<div class="consultaCard">

    <div class="linhaHistorico">

        <div>
            <?= $consulta["nomeAluno"] ?>
            <?= $consulta["sobrenome"] ?>
        </div>

        <div>
            <?= $consulta["idade"] ?> anos
        </div>

        <div>
            <?= date("d/m", strtotime($consulta["datasDisponiveis"])) ?>
        </div>
        
        <div>
            <?= date("H:i", strtotime($consulta["hDisponiveis"])) ?>
        </div>

        <div>
            <?php if(empty($consulta["linkConsulta"])){ ?>

            <input
                type="text"
                id="link"
                placeholder="Link da consulta"
                class="inputLink"
            >

            <?php }else{ ?>

                <a  id="link" href="<?= $consulta["linkConsulta"] ?>" target="_blank">
                    <u>Entrar na consulta</u>
                </a>

            <?php } ?>
        </div>
        <div>

            <?php if($consulta["sttsConsulta"] == "P"){ ?>

                <span class="status pendente">
                    Pendente
                </span>

            <?php }elseif($consulta["sttsConsulta"] == "CF"){ ?>

                <span class="status concluida">
                    Confirmada
                </span>

            <?php }elseif($consulta["sttsConsulta"] == "CC"){ ?>

                <span class="status concluida">
                    Concluída
                </span>

            <?php }else{ ?>

                <span class="status cancelada">
                    Cancelada
                </span>

            <?php } ?>

        </div>
    </div>

    <div class="linhaLink">

        <div>

            <button
                type="button"
                class="btnSalvarLink"
                onclick="salvarLink()"
                value="<?= $consulta['idConsulta'] ?>"
            >
                Salvar
            </button>
        </div>
        <div>
            <button
                type="button" id="btnCancelar"
                class="btnCancelar" value="<?= $consulta['idConsulta'] ?>" onclick="cancelar()">

                Cancelar Consulta

            </button>
        </div>

    </div>

</div>

<?php } ?>

<?php }else{ ?>

    <div class="linhaVazia" style="text-align:center;">
        <span>
            Você não possui atendimentos agendados!
        </span>
    </div>

<?php } ?>
<?php

$pdo=conectar();
    $sqlHistorico = "
SELECT
    a.nomeAluno,
    a.sobrenome,
    h.hDisponiveis,
    h.datasDisponiveis,
    c.idConsulta,
    c.linkConsulta,
    c.sttsConsulta
FROM ".$tblConsulta." c
INNER JOIN ".$tblAluno." a
    ON a.idAluno = c.idAluno
INNER JOIN ".$tblHorarios." h
    ON h.idHorario = c.idHorario
WHERE
    c.idPsicologo = :idPsi
    AND c.sttsConsulta IN ('CC', 'CL');
";

$historicoConsulta = $pdo->prepare($sqlHistorico);
$historicoConsulta->bindValue(
    ":idPsi",
    $_SESSION["Psi"]["idPsicologo"]
);
$historicoConsulta->execute();

$historico = $historicoConsulta->fetchAll(PDO::FETCH_ASSOC);
?>

    <div class="tituloHistorico" style="margin-top: 30px;">
        <h2>Histórico de consultas</h2>
    </div>
    <div class="cabecalhoHistorico">

        <div>Psicólogo(a)</div>
        <div>Data</div>
        <div>Hora</div>

    </div>

    <?php
    if(!empty($historico)){

        foreach($historico as $consulta){
    ?>
    
        <div class="linhaHistorico">

            <div><?= $consulta["nomeAluno"]." ".$consulta["sobrenome"] ?></div>

            <div>
                <?= date(
                    "d/m",
                    strtotime($consulta["datasDisponiveis"])
                ) ?>
            </div>

            <div>
                <?= date(
                    "H:i",
                    strtotime($consulta["hDisponiveis"])
                ) ?>
            </div>

            <div>
                 <?php if($consulta["sttsConsulta"] == "P"){ ?>

                <span class="status pendente">
                    Pendente
                </span>

            <?php }elseif($consulta["sttsConsulta"] == "CF"){ ?>

                <span class="status concluida">
                    Confirmada
                </span>

            <?php }elseif($consulta["sttsConsulta"] == "CC"){ ?>

                <span class="status concluida">
                    Concluída
                </span>

            <?php }else{ ?>

                <span class="status cancelada">
                    Cancelada
                </span>

            <?php } ?>
        </div>
        </div>

    <?php
        }
    }else{
        echo "
        <div class='linhaVazia' style='text-align:center;'>
            <span>
                Sem registros no histórico
            </span>
        </div>";
    }
    ?>
</div>
</div>


    </div>
            
        </section> 
    </div>
</body>
</html>