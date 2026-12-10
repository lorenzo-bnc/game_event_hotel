<?php
    include("../libs/lib_token.php");
    include("../libs/lib_bdd.php");
    include("../libs/lib_log.php");

    if(isset($_COOKIE['auth'])){
        if(!checkJWT($_COOKIE['auth'])){
            echo "false";
        }
    }

    if(isset($_GET['idEvent'])){
        $pdo = getDB();
        try{
            $payload = getPayloadJWT($_COOKIE["auth"]);
            $idUser = $payload["id_utilisateur"];

            $rqt = "SELECT COUNT(*) as reponse
                FROM inscriptions
                WHERE id_evenement = :id_event
                AND id_spectateur = :id_user";

            $stmt = $pdo->prepare($rqt);
            $stmt->execute([
                ":id_event" => $unEvenement['id_evenement'],
                ":id_user" => $idUser,
            ]);

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $dejaInscrit = $result["reponse"];

            if(!$dejaInscrit){
                try{
                    $rqt = "INSERT INTO inscriptions(id_evenement, id_utilisateur)
                        VALUES (id_evenement
                        WHERE id_evenement = :id_event
                        AND id_spectateur = :id_user";

                    $stmt = $pdo->prepare($rqt);
                    $stmt->execute([
                        ":id_event" => $unEvenement['id_evenement'],
                        ":id_user" => $idUser,
                    ]);

                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                }
                catch(PDOException $error){
                    addLog($error->getMessage(), "WARN");
                }
            }
            else{
                echo 'false';
            }
        }
        catch(PDOException $error){
            addLog($error->getMessage(), "WARN");
        }
    }
    else{
        echo 'false';
    }