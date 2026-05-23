<?php
require_once("../modelo/home.php");
session_start();

/* al hacer login se debe crear una sesion nueva que almacene los datos
name y password del usuario, por lo que comprobamos si existe esta sesión antes
de permitir que el usuario acceda a la página principal de la aplicación,
si no existe la sesión, redirecciona al usuario al formulario de login. */
if (!isset($_SESSION["name"])) {
    header("Location: ../index.html");
    exit;

} else {
    /* Si existe la sesión, usamos Try y catch para manejar los posibles
    errores que pueden haber al ejecutar las funciones "getItinerary",
    "getBills", y "getDebt", almacenaremos los datos devueltos por las
    funciones y los preparamos para que el front los utulice (JavaScript) */
    try {
        /* Almacenamos en la sesión los datos "userId" y "groupId" para poder
        acceder a ellos de forma rápida en la aplicación*/
        $name = $_SESSION["name"];
        $password = $_SESSION["password"];
        $userId = getId($name, $password);
        $_SESSION["userId"] = $userId;

        $groupId  = getGroupId($userId);
        $_SESSION["groupId"] = $groupId;

        /* Comprobamos si existe un id_grupo para el usuario, de no exixtir,
        preparamos y devolvemos un array vacio para evitar problemas cuando un nuevo usuario 
        entre a la aplicación*/

        if ($groupId === null) {

            /* En caso de que no exista un id grupo, enviamos al usuario a home.html
            donde podra crear un grupo, generando de este modo el id del mismo */
            header("Location: ../vista/home.html");
            exit;
            
        } else {
            /* La variable $itinerary contiene la información devuelta
            por la función getItinerary, que es un conjunto de datos que usaremos en el front*/
            $itinerary = getItinerary($groupId);

            /* La variable $bills contiene la información devuelta
            por la función getbills, que es un conjunto de datos que usaremos en el front*/
            $bills = getBills($groupId);

            /* La variable $debt contiene la información devuelta
            por la función getDebt, que es un conjunto de datos que usaremos en el front*/
            $debt = getDebt($groupId);

            $arrayId = getArrayId($name, $password);

            /* Almacenamos los datos en un array para poder usarlos en el front */
            $data = [];
            $data["itineraryData"] = $itinerary;
            $data["billsData"] = $bills;
            $data["debtData"] = $debt;
            $data["arrayIdData"] = $arrayId;

            /* datos codificados con formato Json preparados para la consulta desde el front */
            echo json_encode($data);
            exit;
        }

     /* En caso de que ocurra algo inesperado en el bloque try, catch captura
     la excepción que sera usado en un futuro para los mensajes informativos
     necesarios.
        
     En este caso establecemos 500: Que es el código estándar de un error interno del servidor*/
    } catch (Exception $exception) {
        http_response_code(500);
        header("Location: ../index.html");
        exit;
    }
}
