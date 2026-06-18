<?php

function sortearNumeros(){

    $numeros = [];//Array de números

    //Enquanto 
    while(count($numeros) < 6){

        $numero = rand(0, 9);

        // Se o número n estiver no array
        if(!in_array($numero, $numeros)){
            $numeros[] = $numero;
        }
    }
        //Junta todos os números do array
    return implode("", $numeros);
}
    

$_SESSION['pin'] = sortearNumeros();

?>