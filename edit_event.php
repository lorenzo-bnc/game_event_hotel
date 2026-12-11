<?php
    include('./libs/lib_auth.php');
    include("./libs/lib_log.php");

    verifCnx();
    $is_admin = isAdmin($_COOKIE['auth']);

    if(!$is_admin){
        header('Location: index.php');
    }

    $id_event = $_GET['idEvent'];

    $lesEvenements = null;
    $payload = getPayloadJWT($_COOKIE["auth"]);
    $idUser = $payload["id_utilisateur"];

    $pdo = getDB();

    if(
        isset($_POST["nom"]) ||
        isset($_POST["description"]) ||
        isset($_POST["placeMax"]) ||
        isset($_POST["dateHeureDebut"]) ||
        isset($_POST["dateHeureFin"]) ||
        isset($_POST["dateHeureDebutPrevue"]) ||
        isset($_POST["dateHeureFinPrevue"]) ||
        isset($_FILES["pictureEvent"])
        
    ){
        try{
            $champs_a_update = "";
            $flag = [];

            if(isset($_POST['nom']) && $_POST['nom'] != ""){
                $champs_a_update .= "nom = :name,";
                $flag[":name"] = $_POST['nom'];
            };

            if(isset($_POST['description']) && $_POST['description'] != ""){
                $champs_a_update .= "description = :description,";
                $flag[":description" ] = $_POST['description'];
            };

            if(isset($_POST['placeMax']) && $_POST['placeMax'] != ""){
                $champs_a_update .= "places_max = :placeMax,";
                $flag[":placeMax"] = $_POST['placeMax'];
            };

            if(isset($_POST['dateHeureDebut']) && $_POST['dateHeureDebut'] != ""){
                $champs_a_update .= "date_heure_debut = :dateHeureDebut,";
                $flag[":dateHeureDebut"] = $_POST['dateHeureDebut'];
            };

            if(isset($_POST['dateHeureFin']) && $_POST['dateHeureFin'] != ""){
                $champs_a_update .= "date_heure_fin = :dateHeureFin,";
                $flag[":dateHeureFin"] = $_POST['dateHeureFin'];
            };

            if(isset($_POST['dateHeureDebutPrevue']) && $_POST['dateHeureDebutPrevue'] != ""){
                $champs_a_update .= "date_heure_debut_prevue = :dateHeureDebutPrevue,";
                $flag[":dateHeureDebutPrevue"] = $_POST['dateHeureDebutPrevue'];
            };

           if(isset($_POST['dateHeureFinPrevue']) && $_POST['dateHeureFinPrevue'] != ""){
                $champs_a_update .= "date_heure_fin_prevue = :dateHeureFinPrevue,";
                $flag[":dateHeureFinPrevue"] = $_POST['dateHeureFinPrevue'];
            };

            if(isset($_FILES["picture"])){
                $file_type = $_FILES["picture"]["type"];
                $file_name = $_FILES["picture"]["name"];
                $file_tmp_name = $_FILES["picture"]["tmp_name"];

                $isCorrectFileType = false;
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

                $champs_a_update .= "image_url = :url,";
                $flag[":url"] = $file_name;
            };

            $champs_a_update = rtrim($champs_a_update, ',');

            $flag[':id_evenement'] = $id_event;
        
            $rqt = "UPDATE evenements
                    SET $champs_a_update
                    WHERE id_evenement = :id_evenement";

            $stmt = $pdo->prepare($rqt);
            $stmt->execute($flag);

            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            header("Location: edit_event.php");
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
    <title> Profile </title>
</head>
<body>
    <div id="content">
        <header>
            <?php require_once('./includes/navbar.php'); ?>
        </header>
        <main>
            <form method="POST" enctype="multipart/form-data">
                <h1>Modifier vos informations</h1>
                <input type="text" name="nom" placeholder="">
                <textarea type="text" name="description" placeholder=""></textarea>
                <input type="number" name="placeMax" placeholder="">
                <input type="date" name="dateHeureDebut" placeholder="">
                <input type="date" name="dateHeureFin" placeholder="">
                <input type="date" name="dateHeureDebutPrevue" placeholder="">
                <input type="date" name="dateHeureFinPrevue" placeholder="">
                <input type="file" name="picture">
                <button type="submit">Enregistrer</button>
            </form>
        </main>
    </div>

    <?php require_once('./includes/footer.php'); ?>
</body>
</html>

