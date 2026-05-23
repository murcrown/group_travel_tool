<?php
require_once("../modelo/login.php");
//Captura del metodo POST en la variable $requestMethod
$requestMethod = $_SERVER["REQUEST_METHOD"];
/*Datos enviados desde index.html con el formulario, se usaran estos datos 
como parámetros para las funciones necesarias para el correcto manejo del login 
del usuario*/
$name = $_POST["userIdSection"];
$password = $_POST["passwordSection"];
/*Comprobación de la existencia del método POST mediante "isset" 
se han probado dos métodos de comprobación diferentes en los diferentes archivos
a modo de prueba de diferentes formas de realizar la misma función
*/
if (isset($_POST['sendLogin'])) {
    /*usamos try / catch para el control de errores y excepciones
    derante la ejecución de la cincion a la que se llama para la
    verificación de las credenciales del usuario, en esta función pasaremos las variables que 
    declaramos anteriormente como parámetros*/
    try {
        $login = credentialsVerify($name, $password);
        /*En caso de algun error, capturamos la excepción y redirigimos al usuario
        nuevamente a la página de login para que pueda volver a introducir los datos
        de manera correcta*/
    } catch (Exception $exception) {
        http_response_code(500);
        header("Location: ../index.html");
        exit;
    }
    
    http_response_code(200);
    if ($login) {
        //Creamos una sesión para mantener los datos del usuario el tiempo que este en la aplicación
        session_start();
        $_SESSION["name"] = $name;
        $_SESSION["password"] = $password;
        header("Location: ../vista/home.html");       
        exit;
    } else {
        echo "Usuario o contraseña incorrectos";
        header("Location: ../index.html");
        exit;
    }
    //Si el método es cualquier otro que no sea POST, devuelve al usuario al formulario.
} else {
    http_response_code(405);
    header("Location: ../index.html");
    exit;
}
