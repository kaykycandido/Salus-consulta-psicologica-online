<?php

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
    $sql="select p.nome,h.hDisponiveis,datasDisponiveis ,c.idConsulta,linkConsulta,sttsConsulta from ".$tblConsulta." c INNER JOIN ".$tblPsi." p ON p.idPsicologo=c.idPsicologo INNER JOIN ".$tblHorarios." h  ON h.idHorario=c.idHorario where idAluno=:idAluno and sttsConsulta='P' OR sttsConsulta='CF';";

    $consultasAluno=$pdo->prepare($sql);
    $consultasAluno->bindValue(":idAluno",$_SESSION["aluno"]["idAluno"]);
    $consultasAluno->execute();

    $consultas = $consultasAluno->fetchAll(PDO::FETCH_ASSOC);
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
    height: 86vh;
    background: white;
    border-radius:20px;
    padding:25px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
    box-sizing: border-box;
    overflow-y: scroll;

}

.tituloHistorico{

    margin-bottom:20px;

}

.tituloHistorico h2{

    color:#1f2937;

}

.cabecalhoHistorico{

    display:grid;

    grid-template-columns:
    2fr 1fr 1fr 1fr 1fr;

    padding:15px;

    background: #f5f7fa;

    border-radius:12px;

    font-weight:bold;

    color: #374151;

}

.linhaHistorico{

    display:grid;

    grid-template-columns:
    2fr 1fr 1fr 1fr 1fr;

    align-items:center;

    padding:15px;

    margin-top:10px;

    border-radius:12px;

    border:1px solid #e5e7eb;

    transition:.3s;

}
.linhaVazia{

    display:grid;

    align-items:center;

    padding:15px;

    margin-top:10px;

    border-radius:12px;

    border:1px solid #e5e7eb;

    transition:.3s;

}

.linhaHistorico:hover{

    background:#f9fafb;

}


#link{
    color:  rgb(3, 3, 102);
    cursor: pointer;
    &:hover{
        color: blue;
        
    }
}
#msgPsi{
    position: absolute;
    display: none;
    bottom: 5%;
    right: 2%;
    background-color: #00686C;
    font-size: 15px;
    color: white;
    width: 28%;
    height: 12%;
    padding: 8px;
    border-radius: 10px;
    box-shadow: -8px 10px 16px rgba(0, 0, 0, 0.182);    
}
/*/////////////////////////////////////////////////////////////////////////////////////////
DETAILs das consultas
*/

.consultaItem{

    margin-bottom:15px;

    border-radius:15px;

    overflow:hidden;

}

.consultaItem summary{

    list-style:none;

    cursor:pointer;

}

.consultaItem summary::-webkit-details-marker{

    display:none;

}

.detalhesConsulta{

    padding:20px;

    background: #eaeaea;

    display:flex;

    gap:15px;

}

.btnConfirmar{

    background: #39BA4B;

    color: white;

    border:none;

    padding:10px 18px;

    border-radius:10px;

    cursor:pointer;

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

    .consultaItem{
        flex-direction:column;
        align-items:flex-start;
    }

    .detalhesConsulta{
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
        <section id="sec-2"> 
    <div class="historico-consultas">
        
    <div class="tituloHistorico">
        <h2>Próximas consultas</h2>
    </div>
    
    <div class="cabecalhoHistorico">

        <div>Psicólogo(a)</div>
        <div>Data</div>
        <div>Hora</div>
        <div>Link de acesso</div>

    </div>
 <div class="consultaAl">
    <?php if(!empty($consultasAluno)){?>

        

        <?php foreach($consultas as $consulta){
        
        ?>
   
    <details class="consultaItem">

    <summary class="linhaHistorico">

        <div><?php echo $consulta["nome"];?></div>

        <div>
            <?= date("d/m", strtotime($consulta["datasDisponiveis"]));?>
        </div>

        <div>
            <?= date("H:i", strtotime($consulta["hDisponiveis"]));?>
        </div>

        <div><?php if(empty($consulta["linkConsulta"])){?>
            <span id="link" onclick="msgLink()"><u>Indisponível</u></span> 
            
            <?php }else{?> 
            <a href="<?= $consulta["linkConsulta"]?>"><u>Entrar</u></a> 
            <?php }?>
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

            <div id="msgPsi">
                <p>Seu psicólogo ainda não disponibilizou o link da sala aguarde que em breve será liberada.</p></div>
    </summary>

    <div class="detalhesConsulta">
            <input
            id="idConsulta"
                type="hidden"
                name="idConsulta"
                value="<?= $consulta['idConsulta'] ?>">

        <div>
            <button
                type="button" id="btnCancelar"
                class="btnCancelar" value="<?= $consulta['idConsulta'] ?>" onclick="cancelar()">

                Cancelar

            </button>
        </div>        
        <div>
            
            <?php if($consulta['sttsConsulta']== 'CF'){ }else{?>

            <button
                type="button" id="btnConfirmar"
                class="btnConfirmar" value="<?= $consulta['idConsulta'] ?>" onclick="consulta()">

                Confirmar Consulta

            </button>
            <?php }?>
        </div>
        
    </div>

</details>
</div>
    <?php
        }} if(empty($consultas)){
            echo "<div class='linhaVazia' style='text-align:center;'>
                    <span>Você não possui consultas agendadas</span>
            </div>";
        }?>

<?php

$pdo=conectar();
    $sqlHistorico = "
SELECT
    p.nome,
    h.hDisponiveis,
    datasDisponiveis,
    c.idConsulta,linkConsulta,
    sttsConsulta
FROM ".$tblConsulta." c
INNER JOIN ".$tblPsi." p
    ON p.idPsicologo = c.idPsicologo
INNER JOIN ".$tblHorarios." h
    ON h.idHorario = c.idHorario
WHERE
    idAluno = :idAluno
    AND sttsConsulta = 'CC' OR sttsConsulta = 'CL';
";

$historicoConsulta = $pdo->prepare($sqlHistorico);
$historicoConsulta->bindValue(
    ":idAluno",
    $_SESSION["aluno"]["idAluno"]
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

            <div><?= $consulta["nome"] ?></div>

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
        </section> 
    </div>

    </div>
</body>
</html>