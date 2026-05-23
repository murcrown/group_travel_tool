<?php 
require_once("../db.php");
function createProposal($groupId, $proposal, $date){
    //Uso de $dbConnect desde db.php y posterior sentencia sql
    $dbConnect = dbConnect();
    $query = "INSERT INTO itinerario (id_grupo, destino, fecha) VALUES ('$groupId','$proposal','$date')";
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