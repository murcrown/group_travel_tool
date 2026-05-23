<?php
require_once("../modelo/deleteMember.php");
session_start();

//Captura del metodo en la variable $requestMethod
$requestMethod = $_SERVER["REQUEST_METHOD"];

/*Almacenamos los datos extraidos de la sesión en variables 
Para pasarlas como parametro de las funciones*/
if (isset($_SESSION["name"])) {
    $idGroup = $_SESSION["groupId"];
    $deleteIdUser = $_POST["deleteMemberSection"];
} else {
    //Debo añadir mensajes para mostrar con alerts en el front en todos los controladores
    header("Location: ../vista/home.html");
    exit;
}
/*Comprobación del metodo POST y llamada a la función del boton de eliminar grupo,
si existe se ejecutaran las funciones para eliminar tanto el grupo, como los datos
relacionados con este en la BBDD,he tenido un problema con la eliminación de los votos,
se arreglara si me da tiempo antes de la entrega, de no ser asi, se hara despues.
*/
if ($requestMethod === 'POST'){
    try {
        $deleteMember = deleteMember($idGroup, $deleteIdUser);
        //falta mostrar los mensajes que devuelven las funciones en el front con alerts
    } catch (Exception $exception) {
        http_response_code(500);
        header("Location: ../vista/home.html");
        exit;
    }

/* En un primer momento existian diferentes páginas para cada formulario para poder hacer pruebas rápidas,
por esto redirigía constantemente a la página home en los diferentes formularios,
actualmente estas redirecciones pueden no tiene mucho sentido, razon por la cual si el tiempo
lo permite, trabajaran mejor esas redirecciones y añadiran mensajes que se mostraran mediante,
por ejemplo, alerts de JS*/
    http_response_code(200);
    if ($deleteMember ) {
        header("Location: ../vista/home.html");
        $message = "El grupo ha sido borrado correctamente";
        exit;
    } else {
        header("Location: ../vista/home.html");
        $message = "No se ha podido eliminar el grupo";
        exit;
    }
} else {
    http_response_code(405);
    echo json_encode(["message" => "Method Not Allowed"]);
}
?>