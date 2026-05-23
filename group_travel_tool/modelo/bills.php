<?php

require_once("../db.php");
require_once("debt.php");

function createbill($idGroup, $idUser, $description, $amount)
{
    //Uso de $dbConnect desde db.php y posterior sentencia sql
    $dbConnect = dbConnect();
    //Insertamos los datos del gasto realizado en la tabla gastos de la BBDD
    $query = "INSERT INTO gastos (id_grupo, id_usuario, descripcion, monto) VALUES ('$idGroup','$idUser','$description','$amount')";
    $result = mysqli_query($dbConnect, $query);
    //Comprobamos si los datos se han insertado y devolvemos un valor booleano (true/false)
    if ($result) {
        debtCalculator($idGroup, $idUser, $amount);
        dbClose($dbConnect);
        return true;
    } else {
        dbClose($dbConnect);
        return false;
    }
}
?>