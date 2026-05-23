<?php
require_once("../db.php");

function checkMember($idGroup, $addIdUser)
{
    //Uso de $dbConnect desde db.php y posterior sentencia sql
    $dbConnect = dbConnect();
    //buscamos los datos del usuario en la tabla participantes_grupo de la BBDD
    $query = "SELECT id_usuario FROM participantes_grupo WHERE id_grupo = '$idGroup' and id_usuario = '$addIdUser'";
    $result = mysqli_query($dbConnect, $query);
    //si el usuario ya existe, devolvemos un mensaje informativo
    if ($result && mysqli_num_rows($result) > 0) {
        $exist ="El usuario ya forma parte del grupo";
        return $exist;
        dbClose($dbConnect);
    } else {
        //Si no existe llamamos a addMember para añadir el usuario al grupo
        $addedUser = addMember($idGroup, $addIdUser);
        dbClose($dbConnect);
        return $addedUser;
    }
}

function addMember($idGroup, $addIdUser)
{
    //Uso de $dbConnect desde db.php y posterior sentencia sql
    $dbConnect = dbConnect();
    //Insertamos los datos del gasto realizado en la tabla gastos de la BBDD
    $query = "INSERT INTO participantes_grupo (id_grupo, id_usuario) VALUES ('$idGroup','$addIdUser')";
    $result = mysqli_query($dbConnect, $query);
    //Comprobamos si los datos se han insertado y devolvemos un valor booleano (true/false)
    if ($result) {
        dbClose($dbConnect);
        return "El usuario se ha unido al grupo correctamente";
    } else {
        dbClose($dbConnect);
        return "Ha ocurrido un error, el usuario no ha podido unirse al grupo";
    }
}
?>