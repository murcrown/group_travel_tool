<?php 
require_once("../db.php");
function deleteGroup($groupId){
    //Uso de $dbConnect desde db.php y posterior sentencia sql
    $dbConnect = dbConnect();
    $query = "DELETE FROM grupos WHERE id_grupo = '$groupId'";
    $result = mysqli_query($dbConnect, $query);
    //Comprobamos si los datos se han insertado y devolvemos un valor booleano (true/false)
    if ($result) {
        dbClose($dbConnect);
        return true;
    } else {
        dbClose($dbConnect);
        return false;
    }
}

function deleteMembers($groupId){
    //Uso de $dbConnect desde db.php y posterior sentencia sql
    $dbConnect = dbConnect();
    $query = "DELETE FROM participantes_grupo WHERE id_grupo = '$groupId'";
    $result = mysqli_query($dbConnect, $query);
    //Comprobamos si los datos se han insertado y devolvemos un valor booleano (true/false)
    if ($result) {
        dbClose($dbConnect);
        return true;
    } else {
        dbClose($dbConnect);
        return false;
    }
}

function deleteItinerary($groupId){
    //Uso de $dbConnect desde db.php y posterior sentencia sql
    $dbConnect = dbConnect();
    $query = "DELETE FROM itinerario WHERE id_grupo = '$groupId'";
    $result = mysqli_query($dbConnect, $query);
    //Comprobamos si los datos se han insertado y devolvemos un valor booleano (true/false)
    if ($result) {
        dbClose($dbConnect);
        return true;
    } else {
        dbClose($dbConnect);
        return false;
    }
}

function deleteDebts($groupId){
    //Uso de $dbConnect desde db.php y posterior sentencia sql
    $dbConnect = dbConnect();
    $query = "DELETE FROM deudas WHERE id_grupo = '$groupId'";
    $result = mysqli_query($dbConnect, $query);
    //Comprobamos si los datos se han insertado y devolvemos un valor booleano (true/false)
    if ($result) {
        dbClose($dbConnect);
        return true;
    } else {
        dbClose($dbConnect);
        return false;
    }
}

function deleteBills($groupId){
    //Uso de $dbConnect desde db.php y posterior sentencia sql
    $dbConnect = dbConnect();
    $query = "DELETE FROM gastos WHERE id_grupo = '$groupId'";
    $result = mysqli_query($dbConnect, $query);
    //Comprobamos si los datos se han insertado y devolvemos un valor booleano (true/false)
    if ($result) {
        dbClose($dbConnect);
        return true;
    } else {
        dbClose($dbConnect);
        return false;
    }
}
?>