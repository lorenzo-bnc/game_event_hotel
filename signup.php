<?php
//Dev by Pablo & Lorenzo
    include("./libs/lib_bdd.php");
    include("./libs/lib_token.php");
    include("./libs/lib_log.php");
    
    if(isset($_COOKIE['auth'])){
       if(checkJWT($_COOKIE['auth'])){
            header('Location: index.php');
        }
    }

    if(isset($_POST["email"]) && isset($_POST["password"]) && isset($_POST["prenom"])){
        try{
            $prenom = $_POST["prenom"];
            $email = $_POST["email"];
            $password = $_POST["password"];

            $pdo = getDB();

            $rqt = "INSERT INTO utilisateurs (prenom, email, mot_de_passe) 
                VALUES (:prenom, :email, SHA2(:pwd, 256))";

            $stmt = $pdo->prepare($rqt);
            $stmt->execute([
                ":prenom" => $prenom,
                ":email" => $email,
                ":pwd" => $password
            ]);

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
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
    <title>Inscription</title>
</head>
<body>
    <header style="display: none">
    </header>
    <main>
        <form method="POST">
            <h1>S'inscrire</h1>
            <input type="text" name="prenom" placeholder="Prénom" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Mot de passe" required>
            <button type="submit">S'inscrire</button>
            <hr>
            <p>Déjà un compte ? <a href="login.php" class="auth">Se connecter</a></p>
        </form>
    </main>
    <?php require_once('./includes/footer.php'); ?>
</body>
</html>