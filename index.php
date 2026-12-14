<?php
    include('./libs/lib_auth.php');
    include("./libs/lib_log.php");
    include('./libs/lib_utils.php');

    verifCnx();
    $is_admin = isAdmin($_COOKIE['auth']);
    $lesEvenements = null;
    $payload = getPayloadJWT($_COOKIE["auth"]);
    $idUser = $payload["id_utilisateur"];

    $pdo = getDB();
    try{
        $rqt = "SELECT *
            FROM evenements";
            
        $stmt = $pdo->prepare($rqt);
        $stmt->execute();
        $lesEvenements = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    catch(PDOException $error){
        addLog($error->getMessage(), "WARN");
    }
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php require_once('./includes/header.php'); ?>
    <title>Accueil</title>
</head>
<body>
    <header>
        <?php require_once('./includes/navbar.php'); ?>
    </header>
    <main>
        <div class="grid">
            <?php
                foreach($lesEvenements as $unEvenement){
                    $nb_inscrits = 0;
                    $id_event = $unEvenement['id_evenement'];

                    try{
                        $rqt = "SELECT nb_inscrits_evenement(:id_event)";

                        $stmt = $pdo->prepare($rqt);
                        $stmt->execute([
                            ":id_event" => $id_event
                        ]);

                        $result = $stmt->fetch(PDO::FETCH_ASSOC);
                        $nb_inscrits = $result["nb_inscrits_evenement('".$id_event."')"];
                    }
                    catch(PDOException $error){
                        addLog($error->getMessage(), "WARN");
                    }

                    $en_cours = "";
                    $est_termine = "";
                    $finir_event = "";

                    $color = "green";

                    $places_max = $unEvenement['places_max'];
                    $places = "<p style='background-color:$color' class='places'>$nb_inscrits/$places_max</p>";

                    $date = strtotime(date('Y-m-d H:i:s'));

                    if($nb_inscrits == $unEvenement['places_max']){
                        $color = "red";
                        $places = "<p style='background-color:$color' class='places'>COMPLET !</p>";
                    }
                    else if($nb_inscrits > $unEvenement['places_max']){
                        $color = "transparent";
                        $places = "";
                    }
                    else if($nb_inscrits >= ($unEvenement['places_max']/2)){
                        $color = "#c78203";
                        $places = "<p style='background-color:$color' class='places'>$nb_inscrits/$places_max</p>";
                    }

                    $date_heure_debut_prevue = $unEvenement['date_heure_debut_prevue'];
                    $date_heure_fin_prevue = $unEvenement['date_heure_fin_prevue'];
                    $date_heure_fin = $unEvenement['date_heure_fin'];

                    if(est_en_cours($date_heure_debut_prevue, $date_heure_fin_prevue)){
                        $en_cours = "<p style='background-color: red;' class='places'>EN COURS</p>";
                        $finir_event = "<button onclick='end_event($id_event)'>FINIR</button>";
                    }

                    if($date > strtotime($date_heure_fin) && strtotime($date_heure_fin) != null){
                        $places = "";
                        $en_cours = "";
                        $finir_event = "";
                        
                        $color = "gray";
                        $est_termine = "<p style='background-color:$color' class='places'>TERMINÉ !</p>";
                    }
                    
                    

                    try{
                        $rqt = "SELECT COUNT(*) as reponse
                            FROM inscriptions
                            WHERE id_evenement = :id_event
                            AND id_spectateur = :id_user";

                        $stmt = $pdo->prepare($rqt);
                        $stmt->execute([
                            ":id_event" => $id_event,
                            ":id_user" => $idUser,
                        ]);

                        $result = $stmt->fetch(PDO::FETCH_ASSOC);
                        $dejaInscrit = $result["reponse"];
                    }
                    catch(PDOException $error){
                        addLog($error->getMessage(), "WARN");
                    }

                    $inscrit = "S'inscrire";
                    $action = "subscribe($id_event)";

                    if($dejaInscrit){
                        $inscrit = "Se désinscrire";
                        $action = "unsubscribe($id_event)";
                    }

                    if(!$is_admin){
                        echo <<<HTML
                            <div class="card">
                                <div class="card-header">
                                    <h3>{$unEvenement['nom']}</h3>
                                    <div class="infos">
                                        $en_cours
                                        $places
                                        $est_termine
                                    </div>
                                </div>
                                <hr>
                                <img src="{$unEvenement['image_url']}" class="event"/>
                                <hr>
                                <div>
                                    <p>{$unEvenement['description']}</p>
                                    <p>{$unEvenement['date_heure_debut_prevue']}</p>
                                </div>
                                <button onclick="$action">{$inscrit}</button>
                            </div>
                        HTML;
                    }
                    else{
                        echo <<<HTML
                            <div class="card">
                                <div class="card-header">
                                    <h3>{$unEvenement['nom']}</h3>
                                    <div class="infos">
                                        $finir_event
                                        $en_cours
                                        $places
                                        $est_termine
                                    </div>
                                </div>
                                <hr>
                                <img src="{$unEvenement['image_url']}" class="event"/>
                                <hr>
                                <div>
                                    <p>{$unEvenement['description']}</p>
                                    <p>{$unEvenement['date_heure_debut_prevue']}</p>
                                </div>
                            </div>
                        HTML;
                    }
                    
                }
            ?>            
        </div>
    </main>
    <?php require_once('./includes/footer.php'); ?>
</body>
</html>
