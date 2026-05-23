<?php

function dbConnect(){
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "gestion_viajes";
    
    $dbConnect = mysqli_connect($host, $user, $pass, $db);

    if (mysqli_connect_error()) {
        die("Conexión fallida: ");
    } else {
        //echo "Conexión realizada";
    }
    return $dbConnect;
}

function dbClose ($dbConnect){
    mysqli_close($dbConnect);
}

?>