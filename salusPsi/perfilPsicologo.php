<?php
    session_start();
    
    if(empty($_SESSION["Psi"])){

         header("location:..\loginUsu\loginPsi.php");
        exit;
        
    }
   

  
     if($_SESSION["Psi"]["nome"] == 1){
            $_SESSION["Psi"]["nome"] = "Administrador";
    }
    
    include "..\connBanco\conexao.php";
    
    $pdo=conectar();

    $sqlFoto = "select fotoPerfil from ".$tblPsi." where idPsicologo=:v1;";
    $perfil = $pdo->prepare($sqlFoto);
    $perfil->bindValue(":v1",$_SESSION["Psi"]["idPsicologo"]);
    $perfil->execute();

    unset($_SESSION["Psi"]["fotoPerfil"]);

    $foto=$perfil->fetch(PDO::FETCH_ASSOC);
    $_SESSION["Psi"]["fotoPerfil"] = $foto["fotoPerfil"];

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu perfil - Salus</title>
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
    font-family:'Segoe UI', sans-serif;
}

body{
    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    background: #00686C;
    /*radial-gradient(circle at center,
    #00abb1,
    #00868a,
    #00686C);*/
}

.container{
    width:100%;
    display:flex;
    justify-content:center;
    padding:40px;
}

.perfil-card{
    width:100%;
    max-width:1000px;

    background: #f8faf8;;

    border-radius:20px;

    padding:40px;

    box-shadow:
    0 10px 35px rgba(0,0,0,.15);
}

.perfil-card h1{
    color: #1e293b;
    margin-bottom:35px;
}

.perfil-topo{
    display:flex;
    gap:40px;
    flex-wrap:wrap;
}

.foto-area{
    min-width:220px;

    display: flex;
    flex-direction: column;
    align-items: center;
}

.foto-area img{
    width:180px;
    height:180px;

    border-radius:50%;

    object-fit:cover;

    border:5px solid #39BA4B;
}

.btn-foto{
    margin-top:15px;

    background: #39BA4B;
    color:white;

    border:none;
    font-size: 10px;
    padding:8px 10px;

    border-radius:10px;

    cursor:pointer;
}

.dados{
    flex:1;

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(250px,1fr));

    gap:20px;
}

.campo{
    display:flex;
    flex-direction:column;
}

.campo label{
    margin-bottom:5px;
    color:#555;
    font-weight:600;
}

.campo input{
    padding:12px;

    border:1px solid #ddd;

    border-radius:10px;
    outline-color: #00686C;
}

.acoes{
    margin-top:35px;

    display:flex;
    gap:15px;
}

#editar,
#salvar{
    padding:12px 25px;

    border:none;

    border-radius:10px;

    cursor: pointer;

    color: white;

    font-weight:600;
}

#editar{
    background: #3b82f6;

    a{
        text-decoration: none;
        color: white;
    }
}

#salvar{
    background: #39BA4B;
}

@media (max-width:992px){

    .perfil-topo{
        flex-direction:column;
        gap:20px;
    }

}

@media (max-width:768px){

    .perfil-topo{
        flex-direction:column;
        text-align:center;
    }

    .fotoPerfil{
        margin:auto;
    }

}
    </style>
    <main class="container">

        <div class="perfil-card">

            <h1>Meu Perfil</h1>

            <div class="perfil-topo">

                <div class="foto-area">
                    <?php if(!empty($_SESSION["Psi"]["fotoPerfil"])){ ?>

                            <img
                                src="<?= $_SESSION["Psi"]["fotoPerfil"] ?>"
                                >

                        <?php }else{ ?>

                            <img
                                src=""
                                >

                        <?php } ?>
                    <label for="btnfoto" class="btn-foto">Alterar foto de perfil</label>
                    <input id="btnfoto" onchange="fotoperfil()" type="file" accept=".jpg,.jpeg,.png" value="Alterar Foto" hidden>
                </div>
                <div class="dados">

    <div class="campo">
        <label>Nome Completo</label>
        <input
            type="text"
            value="<?= $_SESSION["Psi"]["nome"] ?>"
            readonly>
    </div>

    <div class="campo">
        <label>CPF</label>
        <input
            type="text"
            value="<?=
                preg_replace(
                    '/(\d{3})(\d{3})(\d{3})(\d{2})/',
                    '$1.$2.$3-$4',
                    $_SESSION["Psi"]["cpf"]
                )
            ?>"
            readonly>
    </div>

    <div class="campo">
        <label>Data de nascimento</label>
        <input
            type="text"
            value="<?=
                date(
                    'd/m/Y',
                    strtotime($_SESSION["Psi"]["datanasc"])
                )
            ?>"
            readonly>
    </div>

    <div class="campo">
        <label>Telefone</label>
        <input
            type="text"
            value="<?=
                preg_replace(
                    '/(\d{2})(\d{5})(\d{4})/',
                    '($1) $2-$3',
                    $_SESSION["Psi"]["telefone"]
                )
            ?>"
            readonly>
    </div>

    <div class="campo">
        <label>Gênero</label>
        <input
            type="text"
            value="<?php

                if($_SESSION["Psi"]["genero"] == "M"){

                    echo "Masculino";

                }elseif($_SESSION["Psi"]["genero"] == "F"){

                    echo "Feminino";

                }else{

                    echo "Não informado";

                }

            ?>"
            readonly>
    </div>

    <div class="campo">
        <label>Email</label>
        <input
            type="text"
            value="<?= $_SESSION["Psi"]["email"] ?>"
            readonly>
    </div>

    <div class="campo">
        <label>Alterar senha?<a href="../altSenha/novaSenha.php"><u>Clique aqui</u></a></label>
    </div>

</div>

            </div>

            <div class="acoes">
                <a href="salusHome.php"><button id="editar">
                    Voltar
                </button></a>

                <a href="alterarDados.php"><button id="salvar">
                    Editar
                </button></a>
            </div>

        </div>

    </main>

</body>
</html>