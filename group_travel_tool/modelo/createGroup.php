<?php
require_once("../db.php");

function createGroup($creatorId, $groupName)
{
    $dbConnect = dbConnect();
    /* comprobamos si el usuario ya pertenece a algun grupo llamando a la función
    checkUserHasGroup */
    if(checkUserHasGroup($dbConnect, $creatorId)){
        $result = false;
    } else {
        /* Si el usuario no forma parte de ningun grupo, se crea el grupo con
        el nombre del mismo y la id del creador */
        $query = "INSERT INTO grupos (nombre, id_creador) VALUES ('$groupName','$creatorId')";
        $result = mysqli_query($dbConnect, $query);
    }
    
    if ($result) {
        dbClose($dbConnect);
        return true;
    } else {
        dbClose($dbConnect);
        return false;
    }
}

function membersGroup($creatorId, $groupName, $members)
{
    $dbConnect = dbConnect();
    
    //extraemos de la bbdd la ID del grupo en el que insertaremos los miembros
    /* Esta parte podria ser cambiada usando la información  extraida de la sesión,
    de esta forma podemos saltarnos la extracción de la información id_grupo,
    cambiar cuando sea posible, de momento funciona, así que no es urgente */
    $sql = "SELECT id_grupo from grupos where nombre = '$groupName' and id_creador = '$creatorId'";
    $info = mysqli_query($dbConnect, $sql);
    //Recorremos el array de miembros e insertamos los datos en la bbdd
    if($info && mysqli_num_rows($info) > 0){
        //Usamos fetch_assoc para extraer el id del grupo y lo almacenamos en la variable idGroup
        $row = mysqli_fetch_assoc($info);
        $idGroup = $row ["id_grupo"];
        //Añadimos al creador a la lista de miembros
        array_push($members,$creatorId);

        foreach($members as $memberId){
            if(!checkUserHasGroup($dbConnect, $memberId)){
                $query = "INSERT INTO participantes_grupo(id_grupo, id_usuario) VALUES ('$idGroup','$memberId')";
                $result = mysqli_query($dbConnect, $query);
            } 
        }
        //si se ejecuta todo correctamente, salimos del bucle, cerramos conexión BBDD y  devuelve true
        dbClose($dbConnect);
        return true;

    } else {
        dbClose($dbConnect);
        return false;
    }
}

function checkUserHasGroup($dbConnect, $userId){
    $sql = "SELECT id_grupo from participantes_grupo where id_usuario = '$userId'";
    $info = mysqli_query($dbConnect, $sql);
    /* Comprobamos si la consulta ha sido realizada correctamente y ademas
    si la consulta devuelve al menos una fila, si ambas condiciones se cumplen
    devolvera true, y en caso contrario devolvera false */
    return $info && mysqli_num_rows($info) > 0;
}
?>
