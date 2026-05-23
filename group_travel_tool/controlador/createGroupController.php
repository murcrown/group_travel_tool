<?php
require_once("../modelo/createGroup.php");
session_start();

//Captura del metodo de envio del form en la variable $requestMethod
$requestMethod = $_SERVER["REQUEST_METHOD"];

/*Almacenamos los datos extraidos de la sesión en variables 
Para pasarlas como parametro de las funciones*/
if (isset($_SESSION["name"])) {
    $creatorId = $_SESSION["userId"];
    $groupName = $_POST["groupSection"];
    if (!isset($_POST["membersId"])) {
        $members = array();
    } else {
        $members = $_POST["membersId"];
    }
} else {
    header("Location: ../vista/home.html");
    exit;
}

/* extraemos los datos del usuario almacenados en la sesion para poder usarlos en las funciones
sin necesidad de que el usuario vuelva a introducirlos de manera manual.*/
if ($requestMethod === 'POST') {
    try {
        $createGroup = createGroup($creatorId, $groupName);
        $createMembers = membersGroup($creatorId, $groupName, $members);
    } catch (Exception $exception) {
        http_response_code(500);
        header("Location: ../vista/createGroup.html");
        exit;
    }

    http_response_code(200); //OK
    if ($createGroup && $createMembers) {
        header("Location: ../vista/home.html");
        $groupCreated = "El grupo ha sido creado correctamente";
        exit;
    } else {
        header("Location: ../vista/createGroup.html");
        $createError = "El grupo no ha podido ser creado correctamente, por favor inténtelo nuevamente";
        exit;
    }
} else {
    http_response_code(405);
    echo json_encode(["message" => "Method Not Allowed"]);
}
?>