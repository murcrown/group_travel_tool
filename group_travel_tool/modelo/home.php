<?php
require_once("../db.php");
/* Esta función recoge el id del usuario, para poder usarlo posteriormente
en el resto de la aplicación, el valor es devuelto a homeController.php */
function getId($name, $password)
{
    /*Abrimos la conección a la base de datos, guardamos la query que
    vamos a utilizar para verificar si los usuarios existen y la ejecutamos*/
    $dbConnect = dbConnect();
    $query = "SELECT id_usuario FROM usuarios WHERE nombre = '$name' and password = '$password'";
    $result = mysqli_query($dbConnect, $query);
    /*Comprobamos si los datos existen y devolvemos un valor almacenado
    en una variable para su posterior usoen el controlador*/
    if ($result) {
        $idRow = mysqli_fetch_assoc($result);
        $userId = $idRow["id_usuario"];
        dbClose($dbConnect);
        return $userId;
    } else {
        dbClose($dbConnect);
        return null;
    }
}

/* Esta función recoge el id del grupo, para poder usarlo posteriormente
en el resto de la aplicación, el valor es devuelto a homeController.php */
function getGroupId($userId)
{
    $dbConnect = dbConnect();
    $query = "SELECT id_grupo FROM participantes_grupo WHERE id_usuario = '$userId'";
    $groupResult = mysqli_query($dbConnect, $query);

    if ($groupResult) {
        $groupRow = mysqli_fetch_assoc($groupResult);
        $groupId = $groupRow["id_grupo"];
        dbClose($dbConnect);
        return $groupId;
    } else {
        dbClose($dbConnect);
        return null;
    }
}

/* Esta función recoge el contenido de la tabla "itinerario" de la base de datos,
para poder usarlo posteriormente en el resto de la aplicación, 
el valor es devuelto a homeController.php */
function getItinerary($groupId)
{
    $dbConnect = dbConnect();
    $query = "SELECT id_itinerario, destino, fecha, resultado_votacion FROM itinerario 
    WHERE id_grupo = '$groupId' ORDER BY fecha ASC";
    $itineraryResult = mysqli_query($dbConnect, $query);

    if ($itineraryResult) {
        //Creamos un array vacio en el que almacenaremos los datos de la consulta
        $itinerary = [];

        while ($itineraryRow = mysqli_fetch_assoc($itineraryResult)) {
            $itinerary[] = $itineraryRow;
        }

        dbClose($dbConnect);
        return $itinerary;
    } else {
        dbClose($dbConnect);
        //En caso de no recibir información de la consulta, devolvemos un array vacio
        return [];
    }
}

/* Esta función recoge el contenido de la tabla "gastos" de la base de datos,
para poder usarlo posteriormente en el resto de la aplicación, 
el valor es devuelto a homeController.php */
function getBills($groupId)
{
    $dbConnect = dbConnect();
    $query = "SELECT id_usuario, descripcion, monto, fecha FROM gastos WHERE id_grupo = '$groupId'";
    $billsResult = mysqli_query($dbConnect, $query);

    if ($billsResult) {
        $bills = [];

        while ($billsRow = mysqli_fetch_assoc($billsResult)) {
            $bills[] = $billsRow;
        }

        dbClose($dbConnect);
        return $bills;
    } else {
        dbClose($dbConnect);
        return [];
    }
}

/* Esta función recoge el contenido de la tabla "deudas" de la base de datos,
para poder usarlo posteriormente en el resto de la aplicación, 
el valor es devuelto a homeController.php */
function getDebt($groupId)
{
    $dbConnect = dbConnect();
    $query = "SELECT id_usuario, monto FROM deudas WHERE id_grupo = '$groupId'";
    $debtResult = mysqli_query($dbConnect, $query);

    if ($debtResult) {
        $debt = [];

        while ($debtRow = mysqli_fetch_assoc($debtResult)) {
            $debt[] = $debtRow;
        }

        dbClose($dbConnect);
        return $debt;
    } else {
        dbClose($dbConnect);
        return [];
    }
}

function getArrayId($name, $password)
{
    /*Abrimos la conección a la base de datos, guardamos la query que
    vamos a utilizar para verificar si los usuarios existen y la ejecutamos*/
    $dbConnect = dbConnect();
    $query = "SELECT id_usuario FROM usuarios WHERE nombre = '$name' and password = '$password'";
    $result = mysqli_query($dbConnect, $query);
    /*Comprobamos si los datos existen y devolvemos un valor almacenado
    en una variable para su posterior usoen el controlador*/
    if ($result) {
        $arrayId = [];

        while ($arrayRow = mysqli_fetch_assoc($result)) {
            $arrayId[] = $arrayRow;
        }
        
        dbClose($dbConnect);
        return $arrayId;
    } else {
        dbClose($dbConnect);
        return [];
    }
}
?>