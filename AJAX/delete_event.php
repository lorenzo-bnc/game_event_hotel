<?php
    include('./libs/lib_auth.php');
    include("./libs/lib_log.php");

    if(isset($_COOKIE['auth'])){
        if(!checkJWT($_COOKIE['auth'])){
            echo "false";
        }
    }

    if(isset($_GET['idEvent'])){
        $idEvenement = $_GET["idEvent"];
        $pdo = getDB();

        $payload = getPayloadJWT($_COOKIE["auth"]);
        $idOrganisateur = $payload["id_utilisateur"];

        try{
            $rqt = "DELETE FROM gestions
                    WHERE id_organisateur = :id_orga
                    AND id_evenement = :id_event";

            $stmt = $pdo->prepare($rqt);
            $stmt->execute([
                ":id_orga" => $idOrganisateur,
                ":id_event" => $idEvenement
            ]);
        }
        catch(PDOException $error){
            addLog($error->getMessage(), "WARN");
        }

        try{
            $rqt = "DELETE FROM evenements
                    WHERE id_evenement = :id_event";

            $stmt = $pdo->prepare($rqt);
            $stmt->execute([
                ":id_event" => $idEvenement,
            ]);
        }
        catch(PDOException $error){
            addLog($error->getMessage(), "WARN");
        }

        echo 'true';
    }
    else{
        echo 'false';
    }
?>