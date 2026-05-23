<?php
require_once("../db.php");

function deleteMember($idGroup, $deleteIdUser){
    //Uso de $dbConnect desde db.php y posterior sentencia sql eliminar los datos necesarios 
    $dbConnect = dbConnect();
    $query = "DELETE FROM participantes_grupo WHERE id_usuario = '$deleteIdUser' AND id_grupo = '$idGroup'";
    $result = mysqli_query($dbConnect, $query);
    //Comprobamos si los datos se han insertado y devolvemos un valor booleano (true/false)
    if ($result) {
        $deleteUser = "El usuario ha sido eliminado del grupo";
        dbClose($dbConnect);
        return $deleteUser;
    } else {
        $deleteUser = "El usuario no ha podido ser eliminado";
        dbClose($dbConnect);
        return $deleteUser;
    }
}
?>