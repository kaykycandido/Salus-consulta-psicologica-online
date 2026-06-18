<?php
    session_start();
    
    require_once "PHPMailer-master/src/PHPMailer.php";
    require_once "PHPMailer-master/src/SMTP.php";
    require_once "PHPMailer-master/src/Exception.php";
    require_once "codigo.php";
    /*
        namespace - é a nomeclatura do "objeto" que é definida dentro do arquivo
    */
        //      namespace  + classe
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;

    $mail = new PHPMailer(true);//Ativa o modo debug para ajudar no desenvolvimento (opcional)

    try{

    //Servidor -----------------------------------------
        $mail->SMTPDebug = 0;// :: - para acessar uma classe estatica de impremir todo o processamento na tela (SMTP::DEBUG_SERVER)
        $mail->isSMTP();//Email autenticado para funcionr corretamente
        $mail->Host = 'smtp.gmail.com';// Host(SERVIDOR)  = 'Acessar servidor dos email para enviar emails' (Servidor gmail)
        $mail->SMTPAuth = true;//Trabalhar com este servidor ativo

        $mail-> Username = "salusadministrador@gmail.com";//Email que enviara
        $mail->Password = "wvit tihk qlsz cxpu";// Senha do app criada

        $mail->SMTPSecure= PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = "587";//Porta de acesso
        $mail->CharSet = 'UTF-8';// Acentuação
        $mail->Encoding = 'base64';
    //---------------------------------------------------

        $mail -> setFrom("salusadministrador@gmail.com");// ENviar de 
        $mail-> addAddress($nomes['emailAluno']);// è possivel enviar para vários ao mesmo tempo assim com copy e Ccopy - VER DOCUMENTAÇÂO
        $mail-> addAddress($nomes['emailPsi']);// è possivel enviar para vários ao mesmo tempo assim com copy e Ccopy - VER DOCUMENTAÇÂO

        $mail-> isHTML(true);// Habilita html
        $mail -> Subject= "CANCELAMENTO DE CONSULTA";
        $mail-> Body ="<strong> Sua consulta foi cancelada</strong><br><br>
        Acesse seu perfil para ter mais informações.";// Se ler html mostrará esta msg
        $mail -> AltBody = " Sua consulta foi cancelada
        
        Acesse seu perfil para ter mais informações.
        ";// Se não mostrará essa sem tags

        //send - para enviar     

    }
    catch(Exception $e){
        echo"ERRO AO ENVIAR MENSAGEM : {$mail->$e}";
    }
?>