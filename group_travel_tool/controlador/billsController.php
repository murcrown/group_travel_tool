<?php
require_once("../modelo/bills.php");
session_start();

//Captura del metodo en la variable $requestMethod
$requestMethod = $_SERVER["REQUEST_METHOD"];

/*Almacenamos los datos extraidos de la sesión en variables 
Para pasarlas como parametro de las funciones*/
if (isset($_SESSION["name"])) {
    $idGroup = $_SESSION["groupId"];
    $idUser = $_POST["userIdSection"];
    $amount = $_POST["amountSection"];
    $description = $_POST["descriptionSection"];

} else {
    header("Location: ../vista/home.html");
    exit;
}
/*Comprobación del metodo POST y llamada a la función
// if (isset($_POST["saveUsers"])
se han probado dos métodos de comprobación diferentes en los diferentes archivos
*/
if ($requestMethod === 'POST') {
    try {
        $createBill = createbill($idGroup, $idUser, $description, $amount);
    } catch (Exception $exception) {
        http_response_code(500);
        header("Location: ../vista/home.html");
        //Antes se redirigia a createBills.html, donde se encontraba el formulario
        exit;
    }

/* En un primer momento existian diferentes páginas para cada formulario para poder hacer pruebas rápidas,
por esto redirigía constantemente a la página home en los diferentes formularios,
actualmente esta redirección no tiene mucho sentido, razon por la cual si el tiempo
lo permite, se sustituiran esas redirecciones por mensajes que se mostraran mediante,
por ejemplo, alerts de JS*/
    http_response_code(200); //OK
    if ($createBill ) {
        header("Location: ../vista/home.html");
        $message = "El ticket ha sido creado correctamente";
        exit;
    } else {
        //Antes se redirigia a createBills.html, donde se encontraba el formulario
        header("Location: ../vista/home.html");
        $message = "El ticket no ha podido ser creado correctamente, por favor inténtelo nuevamente";
        exit;
    }
} else {
    http_response_code(405);
    echo json_encode(["message" => "Method Not Allowed"]);
}
?>