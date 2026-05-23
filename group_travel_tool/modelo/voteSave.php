<?php
require_once("../db.php");
//funcion guardar votaciones de los usuarios
function voteSave($userId, $vote, $proposalId, $groupId)
{
    $dbConnect = dbConnect();
    /* Extraemos y guardamos la información del campo voto de la tabla votaciones de la BBDD
    para comprobar si el usuario ya ha votado por esa propuesta */
    $userChecker = "SELECT voto FROM votaciones WHERE id_itinerario = '$proposalId' and id_usuario = '$userId'";
    $resultChecker = mysqli_query($dbConnect, $userChecker);
    /* Si el usuario ya ha votado por esa propuesta, no es posible guardar la información*/
    if ($resultChecker && mysqli_num_rows($resultChecker) > 0) {
        return "El usuario ya ha votado por esta propuesta";
        dbClose($dbConnect);
    } else {
        /* Si el usuario no ha votado, se almacena su voto en la BBDD */
        $query = "INSERT INTO votaciones (id_itinerario, id_usuario, voto) VALUES ('$proposalId','$userId',$vote)";
        $result = mysqli_query($dbConnect, $query);
        /*Comprobamos si los datos se han insertado,
        ademas ejecutamos la función voteChecker para comprobar si todos los miembros
        han votado y resolver posibles empates, finalmente devolvemos un valor booleano (true/false)*/
        if ($result) {
            voteChecker($proposalId, $groupId, $userId);
            dbClose($dbConnect);
            return true;
        } else {
            dbClose($dbConnect);
            return false;
        }
    }
}

//funcion para la verificación si todos los miembros del grupo han votado
function voteChecker($proposalId, $groupId)
{
    $dbConnect = dbConnect();
    /* Usamos count as para la consulta porque de este modo obtendremos un valos numérico
    muy facil de comparar, ejemplo: si hay 5 votos, nos devolvera el valor 5 */
    $sql = "SELECT COUNT(*) AS votes FROM votaciones where id_itinerario = '$proposalId'";
    $result = mysqli_query($dbConnect, $sql);
    /* comprobamos si la consulta ha devuelto algun valor, almacenamos en la variable $totalVotes 
    la información extraida de la consulta anterior */
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $totalVotes = $row["votes"];
    } else {
        dbClose($dbConnect);
        die("ha ocurrido un error o no existe ningun voto");
    }
    // extraemos el número de miembros del grupo
    $membersQuery = "SELECT COUNT(*) AS members FROM participantes_grupo WHERE id_grupo = '$groupId'";
    $membersResult = mysqli_query($dbConnect, $membersQuery);
    //comprobamos igual que con la consulta anterior.
    if ($membersResult && mysqli_num_rows($membersResult) > 0) {
        $row = mysqli_fetch_assoc($membersResult);
        $totalMembers = $row["members"];
    } else {
        dbClose($dbConnect);
        die("ha ocurrido un error");
    }
    /* Comparamos los resultados de las dos consultas, si son iguales 
    llamamos a la función tieBreak para comprobar si hay empates en la votación */
    if ($totalVotes === $totalMembers) {
        votationResult($proposalId, $groupId);
        //Si no son iguales, aun no han votado todos los miembros.
    } else {
        dbClose($dbConnect);
        return "Hay miembros del grupo que no han votado";
    }
}

//funcion para desempatar la votacionesde una propuesta realizada por un usuario
function votationResult($proposalId, $groupId)
{
    /* Aqui no he pasado como parametro la variable $totalVotes
    porque me interesa reccorrer el array con cada voto para poder ver cuales son
    a favor y en contra, no necesito un valor unico con el total de votos. */
    $dbConnect = dbConnect();
    //Seleccionamos todos los votos de la propuesta que nos interesa
    $query = "SELECT voto FROM votaciones WHERE id_itinerario = '$proposalId'";
    $result = mysqli_query($dbConnect, $query);
    //Creamos dos variables que funcionaran como contadores de cada valor
    $true = 0;
    $false = 0;
    //Comprobamos si existen votos y los almacenamos en $totalvotes
    if ($result && mysqli_num_rows($result) > 0) {

        /*Mientras el valor que se esta consultando en el array sea true 
        aumentamos el contador true, de lo contrario aumenta false*/
        while ($row = mysqli_fetch_assoc($result)) {
            if ($row["voto"] == 1) {
                $true++;
            } else {
                $false++;
            }
        }
    } else {
        dbClose($dbConnect);
        die("Ha ocurrido un error en la consulta");
    }
    

    /*Si true es mayor que false, se acepta la propuesta y almacena la información 
    almacenada en la variable $acceptProposal*/
    if ($true > $false) {
        
        $acceptResulQuery = "UPDATE itinerario set resultado_votacion = 'Aceptado' WHERE id_grupo = '$groupId' and id_itinerario = '$proposalId'";
        $acceptQueryResult = mysqli_query($dbConnect, $acceptResulQuery);

        if ($acceptQueryResult) {
            dbClose($dbConnect);
            return "propuesta aceptada";
        } else {
            dbClose($dbConnect);
            die("Error al guardar el resultado");
        }
    }

    /*Si true es menor que false, se rechaza la propuesta y almacena la información 
    almacenada en la variable $rejectProposal*/
    if ($true < $false) {
        
        $rejectResulQuery = "UPDATE itinerario set resultado_votacion = 'Rechazado' WHERE id_grupo = '$groupId' and id_itinerario = '$proposalId'";
        $rejectQueryResult = mysqli_query($dbConnect, $rejectResulQuery);

        if ($rejectQueryResult) {
            dbClose($dbConnect);
            return "propuesta rechazada";
        } else {
            dbClose($dbConnect);
            die("Error al guardar el resultado");
        }
    }

    /*En caso de empate usamos random_int(min,max) para que genere un valor aleatorio 
    comprendido entre los valores establecidos*/
    if ($true === $false) {
        $break = random_int(0, 1);
        
        //Si el número aleatorio es 1, almacenamos "Aceptado" como estado de la propuesta
    }
    if ($break == 1) {
        $saveResulQuery = "UPDATE itinerario set resultado_votacion = 'Aceptado' WHERE id_grupo = '$groupId' and id_itinerario = '$proposalId'";
        $tieQueryResult = mysqli_query($dbConnect, $saveResulQuery);

        if ($tieQueryResult) {
            dbClose($dbConnect);
            return "propuesta aceptada despues del desempate";
        } else {
            dbClose($dbConnect);
            die("Error al guardar el resultado del desempate");
        }
        //Si el valor es 0, almacenamos false, en este caso "Rechazado" como estado de la propuesta
    } else {
        $rejectQuery = "UPDATE itinerario set resultado_votacion = 'Rechazado' WHERE id_grupo = '$groupId' and id_itinerario = '$proposalId'";
        $rejectResult = mysqli_query($dbConnect, $rejectQuery);
    }
    if ($rejectResult) {
        dbClose($dbConnect);
        return "La propuesta ha sido rechazada despues del desempate";
    } else {
        dbClose($dbConnect);
        die("Error al eliminar la propuesta");
    }
}
?>