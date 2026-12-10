<nav>
    <ul>
        <div class="link">
            <li><a href="./index.php">Accueil</a></li>
            <?php
                if($is_admin){
                    echo "<li><a href='./espace_orga.php'>Espace Organisateur</a></li>";
                }
            ?>
        </div>
        <li><a href="./logout.php">Se déconnecter</a></li>
    </ul>
</nav>


<script src="./JS/main.js"></script>