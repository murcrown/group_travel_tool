<?php
require_once("../modelo/voteSave.php");
session_start();
//Captura del metodo de envio del formulario en la variable $requestMethod
$requestMethod = $_SERVER["REQUEST_METHOD"];

if (isset($_SESSION["name"])) {
    $userId = $_SESSION["userId"];
    $groupId = $_SESSION["groupId"];
    $vote = $_POST["trueOrFalse"];
    $proposalId = $_POST["voteIdSection"];
} else {
    header("Location: ../vista/home.html");
    exit;
}

if ($requestMethod === 'POST') {
    try {
        $voteSave = voteSave($userId, $vote, $proposalId, $groupId);
    } catch (Exception $exception) {
        http_response_code(500);
        header("Location: ../vista/home.html");
        exit;
    }

    http_response_code(200);
    if ($voteSave) {
        header("Location: ../vista/home.html");
        exit;
    } else {
        header("Location: ../vista/home.html");
        exit;
    }
} else {
    http_response_code(405);
    header("Location: ../vista/home.html");
}
?>