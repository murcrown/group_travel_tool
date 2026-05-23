<?php
require_once("../db.php");

function credentialsVerify($name, $password)
{
    /*Abrimos la conección a la base de datos, guardamos la query que
    vamos a utilizar para verificar si los usuarios existen y la ejecutamos*/ 
    $dbConnect = dbConnect();
    $query = "SELECT nombre, password from usuarios where nombre = '$name' and password = '$password'";
    $result = mysqli_query($dbConnect, $query);
    /*Comprobamos si los datos existenm y devolvemos un valor booleano
    true o false en función de si existen los datos en la BBDD o no.*/
    if ($result && mysqli_num_rows($result) > 0) {
        dbClose($dbConnect);
        return true;
    } else {
        dbClose($dbConnect);
        return false;
    }
}
?>
