<?php 

$requestMethod = $_SERVER["REQUEST_METHOD"];

if(isset($_POST["closeSession"])){
    session_start();
    session_unset();
    session_destroy();

    header("Location: ../index.html");
        exit;
}
?>