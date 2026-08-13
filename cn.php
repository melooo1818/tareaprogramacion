<?php
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "Inventario";

    $cn = mysqli_connect($host, $user, $pass, $db);

    if(!$cn){
        die("no se conecto a base de datos");
    }
?>