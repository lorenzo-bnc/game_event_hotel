<?php
    include("../libs/lib_token.php");
    include("../libs/lib_bdd.php");
    include("../libs/lib_log.php");

    if(isset($_COOKIE['auth'])){
        if(!checkJWT($_COOKIE['auth'])){
            echo "false";
        }
    }

    $pdo = getDB();
    try{
        $payload = getPayloadJWT($_COOKIE["auth"]);
        $idUser = $payload["id_utilisateur"];

        echo $idUser;
    }
    catch(PDOException $error){
        addLog($error->getMessage(), "WARN");
    }