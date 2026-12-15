<?php
    include('./libs/lib_auth.php');
    include("./libs/lib_log.php");
    verifCnx();

    $is_admin = isAdmin($_COOKIE['auth']);

    if(!$is_admin){
        header('Location: index.php');
    }

    $payload = getPayloadJWT($_COOKIE["auth"]);
    $idUser = $payload["id_utilisateur"];

    if( isset($_POST["nom"]) &&
        isset($_POST["description"]) && 
        isset($_POST["placesMax"]) && 
        isset($_POST["dateHeureDebutPrevue"]) && 
        isset($_POST["dateHeureFinPrevue"]) && 
        isset($_FILES["pictureEvent"])){
            try{
                $nom = $_POST["nom"];
                $description = $_POST["description"];
                $placesMax = $_POST["placesMax"];
                $dateHeureDebutPrevue = $_POST["dateHeureDebutPrevue"];
                $dateHeureFinPrevue = $_POST["dateHeureFinPrevue"];
                
                $file_type = $_FILES["pictureEvent"]["type"];
                $file_name = $_FILES["pictureEvent"]["name"];
                $file_tmp_name = $_FILES["pictureEvent"]["tmp_name"];

                $isCorrectFileType = false;
                $chemin_complet = "";
                
                $file_autorisees = ["JPEG","jpeg","png","PNG","jpg","JPG"];
                foreach($file_autorisees as $unType){
                    if($file_type == 'image/'.$unType){
                        $isCorrectFileType = true;
                    }
                }

                if($isCorrectFileType){
                    $file_url = "./IMG/uploads/";
                    $chemin_complet = $file_url.$file_name;
                    move_uploaded_file($file_tmp_name, $chemin_complet);
                }
                else{
                    exit;
                }

                $pdo = getDB();

                $rqt = "INSERT INTO evenements(nom, description, places_max, date_heure_debut_prevue, date_heure_fin_prevue, image_url)
                        VALUES (:nom, :description, :placesMax, :dateHeureDebutPrevue, :dateHeureFinPrevue, :image_url)";

                $stmt = $pdo->prepare($rqt);
                $stmt->execute([
                    ":nom" => $nom,
                    ":description" => $description,
                    ":placesMax" => $placesMax,
                    ":dateHeureDebutPrevue" => $dateHeureDebutPrevue,
                    ":dateHeureFinPrevue" => $dateHeureFinPrevue,
                    ":image_url" => $chemin_complet,
                ]);

                try{
                    $idEvent = $pdo->lastInsertId();
                    $rqt = "INSERT INTO gestions(id_evenement, id_organisateur)
                        VALUES (:id_event, :id_user)";
                    
                    $stmt = $pdo->prepare($rqt);
                    $stmt->execute([
                        ":id_event" => $idEvent,
                        ":id_user" => $idUser
                    ]);

                    header('Location: espace_orga.php');
                }
                catch(PDOException $error){
                    addLog($error->getMessage(), "WARN");
                }
            }
            catch(PDOException $error){
                addLog($error->getMessage(), "WARN");
            }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php require_once('./includes/header.php'); ?>
</head>
<body>
    <div id="content">
        <header>
            <?php require_once('./includes/navbar.php'); ?>
        </header>
        <main>
            <form method="POST" enctype="multipart/form-data">
                <h1>Créer un événement</h1>
                <input type="text" name="nom" placeholder="Nom" required>
                <textarea type="text" name="description" placeholder="Description"></textarea>
                <input type="number" name="placesMax" placeholder="Places max" required>
                <input type="datetime-local" min="<?= date('Y-m-d\TH:i') ?>" name="dateHeureDebutPrevue" placeholder="Date heure prevue" required>
                <input type="datetime-local" min="<?= date('Y-m-d\TH:i') ?>" name="dateHeureFinPrevue" placeholder="Date fin prevue" required>
                <input type="file" name="pictureEvent" required>
                <button type="submit">Créer l'évènement</button>
            </form>
        </main>
    </div>
    <?php require_once('./includes/footer.php'); ?>
</body>
</html>
