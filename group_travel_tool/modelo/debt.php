<?php
require_once("../db.php");

function debtCalculator($idGroup, $idUser, $amount)
{
   
    $dbConnect = dbConnect();
    /* Usamos count as para la consulta porque de este modo obtendremos un valos numérico
    muy facil de comparar, ejemplo: si hay 5 votos, nos devolvera el valor 5 */
    $sql = "SELECT COUNT(*) AS members FROM participantes_grupo WHERE id_grupo = '$idGroup'";
    $membersResult = mysqli_query($dbConnect, $sql);

    if ($membersResult && mysqli_num_rows($membersResult) > 0) {
        $row = mysqli_fetch_assoc($membersResult);
        $membersTotal = $row["members"];
    } else {
        dbClose($dbConnect);
        die("Grupo vacío");
    }

    $proportionalDebt = (float)$amount / (float)$membersTotal;
    $payerDebt = (float)$amount - (float)$proportionalDebt;

    $resultDebt = createOrUdpate($dbConnect, $idUser, $idGroup, $payerDebt);

    if(!$resultDebt){
        dbClose($dbConnect);
        die("Error en la actualización de la deuda");
    }

    $queryMembersDebt = "SELECT id_usuario FROM participantes_grupo WHERE id_grupo = '$idGroup' and id_usuario != '$idUser'";
    $resultMembersDebt = mysqli_query($dbConnect, $queryMembersDebt);

    while ($rowMembers = mysqli_fetch_assoc($resultMembersDebt)){
        $memberId = $rowMembers["id_usuario"];
        $newMembeDebt = -$proportionalDebt;
        
        $resultDebt = createOrUdpate($dbConnect, $memberId, $idGroup, $newMembeDebt);
        
        if(!$resultDebt){
            dbClose($dbConnect);
            die("Error en la actualización de la deuda");
        }
    }
    dbClose($dbConnect);
}

function createOrUdpate($dbConnect,$memberId, $idGroup, $debt){
    $checker = "SELECT id_deuda from deudas WHERE id_usuario = '$memberId' and id_grupo = '$idGroup'";
    $resultChecker = mysqli_query($dbConnect, $checker);

    if($resultChecker && mysqli_num_rows($resultChecker) > 0){
        $queryDebt = "UPDATE deudas set monto = monto + $debt WHERE id_grupo = '$idGroup' and id_usuario = '$memberId'";
        $resultDebt = mysqli_query($dbConnect, $queryDebt);
    } else {
        $queryDebt = "INSERT INTO deudas (id_grupo, id_usuario, monto) VALUES ('$idGroup', '$memberId', '$debt')";
        $resultDebt = mysqli_query($dbConnect, $queryDebt);
    }
    return $resultDebt;
 }
