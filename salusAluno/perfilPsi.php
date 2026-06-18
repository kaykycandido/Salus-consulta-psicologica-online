<?php
    
    session_start();
    if(empty($_SESSION["aluno"])){

        header("location:..\loginUsu\loginAluno.php");
        exit;
        
    }
    if(empty($_SESSION["perfilPsi"])){

        header("location:salusPsicologos.php");
        exit;    
    }
    
    include "..\connBanco\conexao.php";

    if(isset($_SESSION["msgToast"])){

        $mensagem = $_SESSION["msgToast"];

        unset($_SESSION["msgToast"]);
    }
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil do Psicólogo - Salus</title>
    <link rel="shortcut icon" href="../image/salus.png" type="image/x-icon">
    <link rel="stylesheet" href="../css/design.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="../script/jquery-3.7.1.js"></script>
    <script src="../script/jquery_mask.js"></script>
    <script src="../script/script.js" defer></script>
</head>

<body>
    <style>
        *{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    min-height:100vh;

    background:#00686C;

    padding:40px;
}

.container{
    display:flex;
    justify-content:center;
}

.perfil-card{
    width:100%;
    max-width:1200px;

    background:white;

    border-radius:25px;

    padding:40px;

    box-shadow:0 15px 40px rgba(0,0,0,.15);
}

.topo{
    display:flex;
    gap:40px;
    flex-wrap:wrap;

    margin-bottom:40px;
}

.foto-area{
    display:flex;
    flex-direction:column;
    align-items:center;
}

.foto-area img{
    width:220px;
    height:220px;

    border-radius:50%;

    object-fit:cover;

    border:6px solid #3ab34a;
}

.btn-contato{
    margin-top:20px;

    background:#3ab34a;

    color:white;

    border:none;

    padding:12px 20px;

    border-radius:10px;

    cursor:pointer;
}

.informacoes{
    flex:1;
}

.informacoes h1{
    color:#1f2937;
    margin-bottom:15px;
}

.informacoes p{
    margin-bottom:10px;
    color:#555;
}

.tags{
    display:flex;
    flex-wrap:wrap;
    gap:10px;

    margin-top:20px;
}

.tags span{
    background:#3ab34a;

    color:white;

    padding:8px 14px;

    border-radius:20px;

    font-size:.9rem;
}

.sobre{
    margin-bottom:40px;
}

.sobre h2{
    margin-bottom:15px;
    color:#1f2937;
}

.sobre p{
    color:#666;
    line-height:1.6;
}

.agenda h2{
    margin-bottom:20px;
    color:#1f2937;
}

.horarios{
    display:flex;
    flex-wrap:wrap;
    gap:15px;

    margin-bottom:40px;
}


.cardHorario{

    display:inline-block;
    width:80px;
    padding:8px;
    margin:10px;
    text-align:center;
    border:2px solid #3ab34a;
    border-radius:12px;
    cursor:pointer;
    transition:.3s;
    background:white;

    &:hover{
        background: #3ab34a;
        color: white;
        border-color: #3ab34a;
    }
}

input[type="radio"]:checked + .cardHorario{

    background: #3ab34a;

    color: white;

    border-color: #3ab34a;

}

.estatisticas{
    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(200px,1fr));

    gap:20px;

    margin-bottom:40px;
}

.card-info{
    background:#f7fafc;

    padding:25px;

    border-radius:15px;

    text-align:center;
}

.card-info h3{
    color:#3ab34a;
    font-size:2rem;
}

.card-info p{
    color:#666;
    margin-top:10px;
}

.acoes{
    text-align:center;
}

.btn-agendar{
    background:#3ab34a;

    color:white;

    border:none;

    padding:15px 40px;

    font-size:1rem;

    border-radius:12px;

    cursor:pointer;

    transition:.3s;
}

.btn-agendar:hover{
    background-color: #2e933b;
}
form{
    text-align: center;
}
.toastMsg{
    position: absolute;
    bottom: 5%;
    right: 2%;
    background-color: #3ab34a;
    width: 28%;
    height: 13%;
    padding: 8px;
    border-radius: 10px;
    box-shadow: 0 5px 16px rgba(0, 0, 0, 0.182);
    
    transform: translateX(100%);
    animation: moveleft 0.3s linear forwards;/*nome da animação , tempo , tipo*/


      h3{
        color: #f7fafc;
        margin: 0;
        margin-top: 2%;
      }
      p{
        color: #f7fafc;
      }
}
/*chaves de acesso*/
@keyframes moveleft{

    100%{
        transform: translateX(0);
    }
}

.toastMsg::after{
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 99%;/**/
    height: 6px;
    border-bottom-left-radius: 10px;
    border-bottom-right-radius: 10px;
    background-color: #00686C;
    animation: anim 5s linear forwards;/*nome da animação , tempo , tipo*/
}

@keyframes anim {

    100%{
        width: 0;
    }
    
}
#btnVol{
    position: fixed;
    top: 2%;
    left: 1%;
    padding:7px 15px;
    border:none;
    border-radius:14px;
    cursor:pointer;
    color:white;
    background: #3b82f6;
    text-decoration: none;
}
    </style>
    <a id="btnVol" href="salusPsicologos.php">Voltar</a>
    <main class="container">

        <section class="perfil-card">

            <div class="topo">

                <div class="foto-area">
                    <?php if(!empty($_SESSION["perfilPsi"]["fotoPerfil"])){?>
                    <img src="<?= $_SESSION["perfilPsi"]["fotoPerfil"] ?>?>" alt="">
                    <?php }else{?>
                    <img src="../image/perfilNulo.png" alt="">
                     <?php }?>
                </div>

                <div class="informacoes">

                    <h1><?php if($_SESSION["perfilPsi"]["genero"]=="Masculino"){echo "Dr. ".$_SESSION["perfilPsi"]["nome"];}
                                else{echo "Dra. ".$_SESSION["perfilPsi"]["nome"];}?></h1>

                    <p><strong>CRP: </strong><?php echo preg_replace(
                                            '/(\d{2})(\d+)/',
                                            '$1/$2',
                                            $_SESSION["perfilPsi"]["crp"]);?></p>

                    <p><strong>E-mail: </strong><?php echo $_SESSION["perfilPsi"]["email"];?></p>

                    <p><strong>Idade: </strong><?php echo $_SESSION["perfilPsi"]["idade"];?> anos</p>

                    <p><strong>Público: </strong> Estudantes</p>

                    <div class="tags">

                        <span>Ansiedade Acadêmica</span>
                        <span>Gestão do Tempo</span>
                        <span>Organização dos Estudos</span>
                        <span>Motivação</span>
                        <span>Autoconhecimento</span>

                    </div>

                </div>

            </div>

            <div class="sobre">

                <h2>Sobre o Profissional</h2>

                <p>
                    Psicólogo com experiência no acompanhamento de estudantes,
                    auxiliando no desenvolvimento emocional, organização dos estudos
                    e enfrentamento da ansiedade acadêmica.
                </p>

            </div>

            <div class="agenda">

                <h2>Horários Disponíveis</h2>
                <form action="direcionarPerfil.php" method="post">
                <div class="horarios">
                    <?php

                    try{

                        $pdo=conectar();

                        $sql = "SELECT * FROM ".$tblHorarios."
                                WHERE idPsi=:v1
                                AND sttsHorario='D' and datasDisponiveis >=GETDATE() ORDER BY datasDisponiveis ASC";

                        $resultado = $pdo->prepare($sql);

                        $resultado->bindValue(
                            ":v1",
                            $_SESSION["perfilPsi"]['idPsicologo']
                        );

                        $resultado->execute();

                        $horariosPsi =
                        $resultado->fetchAll(PDO::FETCH_ASSOC);

                    }catch(Exception $erro){

                        echo "ATENÇÃO, erro na consulta: ".
                        $erro->getMessage();

                    }

                    if(empty($horariosPsi)){

                        echo "
                            <p>
                                Este psicólogo não disponibilizou
                                horários para agendamento.
                            </p>
                        ";

                    }else{

                        foreach($horariosPsi as $horarios){

                            $idHorario =$horarios['idHorario'];

                            ?>

                            <input
                                type="radio"
                                name="idHorario"
                                id="horario<?= $idHorario ?>"
                                value="<?= $idHorario?>"
                                hidden required>

                            <label
                                class="cardHorario"
                                for="horario<?= $idHorario?>">

                                <?= date(
                                    'd/m',
                                    strtotime(
                                        $horarios['datasDisponiveis']
                                    )
                                ) ?>
                                <span> às</span>
                                <br>

                                <?= date(
                                    'H:i',
                                    strtotime(
                                        $horarios['hDisponiveis']
                                    )
                                ) ?>

                            </label>

                            <?php

                        }
                        
                        
                        echo "</div><button
                type='submit'
                class='btn-agendar'>

                Agendar Consulta

            </button>";
                    }
                    ?>
                

                            

            </form>

            </div>

            <!--<div class="estatisticas">

                <div class="card-info">
                    <h3>0</h3>
                    <p>Consultas Realizadas</p>
                </div>

                <div class="card-info">
                    <h3>0.0★</h3>
                    <p>Avaliação Média</p>
                </div>

                <div class="card-info">
                    <h3>0</h3>
                    <p>Alunos Atendidos</p>
                </div>

            </div>-->
        
        </section>

    </main>
    <div>
        <div id="toastMsg">
            <h3 id="text"></h3>
            <p id="subMsg"></p>
        </div>
    </div>
</body>
<script>
    
    function toast(mensagem){

        let msg= document.getElementById("toastMsg");
        let texto=document.getElementById("text");
        let sub = document.getElementById("subMsg");

        msg.classList.add("toastMsg");
        texto.innerText = mensagem;
        sub.innerText = "Verifique mais informações na página de agendamentos";
        
        msg.addEventListener("focus", ()=>{
            
        })
        setTimeout(()=>{msg.remove()}, 5000)
    }

    let msg = "<?= $mensagem ?>"

    if(msg){toast(msg)}   
</script>
</html>