<?php
require_once("../modelo/createProposal.php");
session_start();
//Captura del metodo en la variable $requestMethod
$requestMethod = $_SERVER["REQUEST_METHOD"];

if (isset($_SESSION["name"])) {
    $groupId = $_SESSION["groupId"];
} else {
    header("Location: ../vista/home.html");
    exit;
}

if ($requestMethod === 'POST') {
    try {
        $proposal = $_POST["proposalSection"];
        $date = $_POST["dateSection"];
        createProposal($groupId, $proposal, $date);
    } catch (Exception $exception) {
        http_response_code(500);
        header("Location: ../vista/home.html");
        exit;
    }

    http_response_code(200);
    if ($createProposal) {
        header("Location: ../vista/home.html");
        exit;
    } else {
        header("Location: ../vista/home.html");
        exit;
    }
} else {
    http_response_code(405);
    header("Location: ../vista/home.html");
    exit;
}
?>