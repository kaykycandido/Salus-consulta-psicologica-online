<?php
    session_start();

    unset($_SESSION['Psi']);
    session_destroy();
    exit(header("location:..\loginusu\loginPsi.php"));
?>