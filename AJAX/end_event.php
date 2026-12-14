<?php
    include("../libs/lib_token.php");
    include("../libs/lib_bdd.php");

    if(isset($_COOKIE['auth'])){
        if(!checkJWT($_COOKIE['auth'])){
            echo "false";
        }
    }

    if(isset($_GET['idEvent'])){
        $pdo = getDB();
        $id_event = $_GET['idEvent'];
        try{
            $rqt = "SELECT date_heure_fin
                FROM evenements
                WHERE id_evenement = :id_event";

            $stmt = $pdo->prepare($rqt);
            $stmt->execute([
                ":id_event" => $id_event
            ]);

            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            $dejaFini = false;
            if($result["date_heure_fin"] != null){
                $dejaFini = true;
            };
           
            if(!$dejaFini){
                try{
                    $date_actuel = date('Y-m-d H:i:s');
                    $rqt = "UPDATE evenements
                        SET date_heure_fin = :date_actuel
                        WHERE id_evenement = :id_event";

                    $stmt = $pdo->prepare($rqt);
                    $stmt->execute([
                        ":date_actuel" => $date_actuel,
                        ":id_event" => $id_event
                    ]);

                    $stmt->fetch(PDO::FETCH_ASSOC);
                    echo 'true';
                }
                catch(PDOException $error){
                    $error->getMessage();
                }
            }
            else{
                echo 'false';
            }
        }
        catch(PDOException $error){
            $error->getMessage();
        }
    }
    else{
        echo 'false';
    }