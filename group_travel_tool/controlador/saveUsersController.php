<?php

require_once("../modelo/saveUsers.php");
//Captura del metodo en la variable $requestMethod
$requestMethod = $_SERVER["REQUEST_METHOD"];
/*Datos enviados desde createUser.html con el formulario, se usaran estos datos 
como parámetros para las funciones necesarias para el correcto manejo del login 
del usuario*/
$name = $_POST["useridSection"];
$password = $_POST["passwordSection"];
$email = $_POST["emailSection"];

/*Comprobación de la existencia del método POST mediante "isset" 
se han probado dos métodos de comprobación diferentes en los diferentes archivos
a modo de prueba de diferentes formas de realizar la misma función
*/
if (isset($_POST['saveUsers'])) {
    //La solicitud ha tenido éxito y el programa puede continuar ejecutándose
    http_response_code(200); 
    $creation = createUser($name, $password, $email);
    //Si todo ha salido bien, te redirecciona a la página home de la aplicación
    if ($creation) {
        header("Location: ../index.html");
        exit;
    } else {
        //Si ha ocurrido algún error, te devuelve al formulario para que vuelvas a intentarlo
        header("Location: ../vista/createUser.html");
        exit;
    }
} else {
    //Si el método no es el esperado, te devuelve al formulario
    http_response_code(405);
    header("Location: ../vista/createUser.html");
    exit;
}
?>