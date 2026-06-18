<?php

// Função para ocultar parte do email
function ocultarEmail(){

    // Divide o email em duas partes usando o @
    // Exemplo:
    // "kayky@gmail.com"
    // vira:
    // ["kayky", "gmail.com"]
    $partes = explode("@", $_SESSION["email"]);

    // Pega a primeira parte do email (antes do @)
    // Resultado: "kayky"
    $nome = $partes[0];

    // Pega o domínio do email (depois do @)
    // Resultado: "gmail.com"
    $dominio = $partes[1];

    // Define quantas letras serão mostradas
    // min() pega o menor valor entre:
    // 2 OU o tamanho do nome
    // Isso evita erro em emails pequenos
    $mostrar = min(2, strlen($nome));

    // Retorna o email mascarado
    return

           // Pega as primeiras letras do nome
           // Exemplo:
           // substr("kayky", 0, 2)
           // Resultado: "ka"
           substr($nome, 0, $mostrar)

           // Junta com:
           .

           // Repete * na quantidade restante de letras
           // Exemplo:
           // strlen("kayky") = 5
           // 5 - 2 = 3
           // Resultado: "***"
           str_repeat("*", strlen($nome) - $mostrar)

           // Junta com:
           .

           // Adiciona o @ novamente
           "@"

           // Junta com:
           .

           // Adiciona o domínio do email
           $dominio;
    }


        // Exemplo de uso
        //$email = "kayky@gmail.com";

        // Mostra o email oculto
        //echo ocultarEmail($email);

?>