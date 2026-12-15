<?php
    include('./libs/lib_auth.php');
    include("./libs/lib_log.php");
    verifCnx();

    $is_admin = isAdmin($_COOKIE['auth']);

    if(!$is_admin || !isset($_GET['idEvent'])){
        header('Location: index.php');
    }

    $id_event = $_GET['idEvent'];
    $pdo = getDB();

    try{
        $rqt = "SELECT * 
            FROM evenements 
            WHERE id_evenement = :id_event";

        $stmt = $pdo->prepare($rqt);
        $stmt->execute([
            ":id_event" => $id_event
        ]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $dataEvent = $result;
    }
    catch(PDOException $error){
        addLog($error->getMessage(), "WARN");
    }

    if(
        isset($_POST["nom"]) ||
        isset($_POST["description"]) ||
        isset($_POST["placeMax"]) ||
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
                $champs_a_update .= "description = :desc,";
                $flag[":desc" ] = $_POST['description'];
            };

            if(isset($_POST['placeMax']) && $_POST['placeMax'] != ""){
                $champs_a_update .= "places_max = :placeMax,";
                $flag[":placeMax"] = $_POST['placeMax'];
            };

            if(isset($_POST['dateHeureDebutPrevue']) && $_POST['dateHeureDebutPrevue'] != ""){
                $champs_a_update .= "date_heure_debut_prevue = :dateHeureDebutPrevue,";
                $flag[":dateHeureDebutPrevue"] = $_POST['dateHeureDebutPrevue'];
            };

           if(isset($_POST['dateHeureFinPrevue']) && $_POST['dateHeureFinPrevue'] != ""){
                $champs_a_update .= "date_heure_fin_prevue = :dateHeureFinPrevue,";
                $flag[":dateHeureFinPrevue"] = $_POST['dateHeureFinPrevue'];
            };

            if(isset($_FILES["pictureEvent"]) && $_FILES["pictureEvent"]['error'] == 0){
                $file_type = $_FILES["pictureEvent"]["type"];
                $file_name = $_FILES["pictureEvent"]["name"];
                $file_tmp_name = $_FILES["pictureEvent"]["tmp_name"];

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
                $flag[":url"] = $chemin_complet;
            };

            $champs_a_update = rtrim($champs_a_update, ',');

            $flag[':id_evenement'] = $id_event;
        
            $rqt = "UPDATE evenements
                    SET $champs_a_update
                    WHERE id_evenement = :id_evenement";

            $stmt = $pdo->prepare($rqt);
            $stmt->execute($flag);

            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            header("Location: espace_orga.php");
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
    <title><?= $dataEvent['nom'] ?></title>
</head>
<body>
    <div id="content">
        <header>
            <?php require_once('./includes/navbar.php'); ?>
        </header>
        <main>
            <h1><?= $dataEvent['nom'] ?></h1>
            <form method="POST" enctype="multipart/form-data">
                <h1>Modifier <?= $dataEvent['nom'] ?></h1>
                <input type="text" name="nom" placeholder="<?= $dataEvent['nom'] ?>">
                <textarea type="text" name="description" placeholder="<?= $dataEvent['description'] ?>"></textarea>
                <input type="number" name="placeMax" placeholder="<?= $dataEvent['places_max'] ?>">
                <input type="datetime-local" min="<?= date('Y-m-d\TH:i') ?>" name="dateHeureDebutPrevue" placeholder="<?= date('d/m/Y h\hi', strtotime($dataEvent['date_heure_debut_prevue'])) ?>">
                <input type="datetime-local" min="<?= date('Y-m-d\TH:i') ?>" name="dateHeureFinPrevue" placeholder="<?= $dataEvent['date_heure_fin_prevue'] ?>">
                <input type="file" id="preview" name="pictureEvent" class="edit_image" style="background-image: url('<?= $dataEvent['image_url'] ?>');">
                <button type="submit">Enregistrer</button>
            </form>
        </main>
    </div>

    <?php require_once('./includes/footer.php'); ?>
</body>
</html>

