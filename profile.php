<?php
include("./libs/lib_auth.php");
verifCnx();

$payload = getPayloadJWT($_COOKIE['auth']);
$id_user= $payload['id_user'];
$pdo = getDB();


if(
    isset($_POST['email'])||
    isset($_POST['nom'])||
    isset($_POST['prenom'])||
    isset($_POST['password'])
)
{
    try{
        $champ_a_update = "";
        $flag = [];

        if(isset($_POST['email']) && $_POST['email'] != ""){
            $champ_a_update .= "email";
        }
    }
    catch(PDOException $error){
        $error->getMessage();
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <?php require_once('./includes/header.php'); ?>
</head>

<body>
    <header>
        <?php require_once('./includes/navbar.php')?>
    </header>
    <main>
        <form method="POST">
            <input type="email" name="email" placeholder="<?= $dataUser['email'] ?>">
            <input type="text" name="nom" placeholder="<?= $dataUser['nom'] ?>">
            <input type="text" name="prenom" placeholder="<?= $dataUser['prenom'] ?>">
            <input type="pwd" name="password" placeholder="<?= $dataUser['*********'] ?>">
            <button type="submit">Enregistrer</button>
        </form>
    </main>
</body>
</html>