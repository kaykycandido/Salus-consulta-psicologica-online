<?php
            // NOME DO PSICÓLOGO
        $namePsi = filter_input(
            INPUT_POST,
            "namePsi",
            FILTER_SANITIZE_SPECIAL_CHARS
        );

        // EMAIL DO PSICÓLOGO
        $emailPsi = filter_input(
            INPUT_POST,
            "emailPsi",
            FILTER_VALIDATE_EMAIL
        );

        // TELEFONE
        $foneOrgm = filter_input(
            INPUT_POST,
            'fonePsi',
            FILTER_SANITIZE_NUMBER_INT
        );

        // Remove tudo que não for número
        $fonePsi = preg_replace('/[^0-9]/', '', $foneOrgm);

        // CRP
        $crpPsi = filter_input(
            INPUT_POST,
            'crpPsi',
            FILTER_SANITIZE_NUMBER_INT
        );

        // STATUS
        $sttsPsi = filter_input(
            INPUT_POST,
            "stts",
            FILTER_SANITIZE_SPECIAL_CHARS
        );


        if(empty($namePsi) || empty($emailPsi) || empty($fonePsi) || empty($crpPsi) || empty($sttsPsi)){
            exit(json_encode("Preencha os campos obrigatórios", JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));
        };

        //exit(json_encode("Nome: ".$namePsi."<br>Email: ".$emailPsi."<br>Fone: ".$fonePsi."<br>CRP: ".$crpPsi."<br>Status: ".$sttsPsi, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));


    try{

        include "..\connBanco\conexao.php";

        $sql= "INSERT INTO ".$tblPsi."(nome,crp,telefone,email,statusPsi) VALUES(:c1,:c2,:c3,:c4,:c5);";

        $pdo = conectar();
        $insert = $pdo -> prepare($sql);

        $insert->bindValue(":c1",$namePsi);
        $insert ->bindValue(":c2", $crpPsi);
        $insert ->bindValue(":c3", $fonePsi);
        $insert ->bindValue(":c4", $emailPsi);
        $insert ->bindValue(":c5", $sttsPsi);

        $insert->execute();
        
                     //ACENTUAÇÂO      ,  //Não adicionar \ nas / ("\/\/") , // transformar em números literais
        exit(json_encode("Recebemos seu cadastro! Aguarde que retornaremos mais informações em breve.", JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));

    }catch(Exception $erro){
        exit(json_encode("ATENCÂO - erro na inclusão ".$erro -> getmessage(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK));
    }
?>