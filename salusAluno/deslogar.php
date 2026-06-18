<?php
    session_start();

    unset($_SESSION["aluno"]);

    session_destroy();
    exit(header("location:..\loginusu\loginAluno.php"));
?>