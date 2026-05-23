<?php

require_once("../db.php");

function createUser($name, $password, $email)
{
    /*Abrimos la conección a la base de datos, guardamos la query que
    vamos a utilizar para crear un nuevo usuario y la ejecutamos*/
    $dbConnect = dbConnect();
    $query = "INSERT INTO usuarios (nombre, password, email) VALUES ('$name','$password','$email')";
    $result = mysqli_query($dbConnect, $query);
    /*Comprobamos si los datos han sido creados y devolvemos un valor booleano
    true o false en función de si existen los datos en la BBDD o no.*/
    if ($result) {
        dbClose($dbConnect);
        return true;
    } else {
        dbClose($dbConnect);
        return false;
    }
}
//mejorar la seguridad, evitar sqlinjection, contraseña encriptada, etc
//importante acordarme de redireccionar a la página home.
?>
