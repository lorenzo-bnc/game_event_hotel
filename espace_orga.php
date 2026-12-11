<?php
    include('./libs/lib_auth.php');
    include("./libs/lib_log.php");

    verifCnx();
    $is_admin = isAdmin($_COOKIE['auth']);
    $lesEvenements = null;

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
                 
        </div>
    </main>
    <footer>

    </footer>
</body>
</html>