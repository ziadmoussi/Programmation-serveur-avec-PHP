<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Vérification</title>
</head>
<body>
    <?php
        $utilisateur = $_POST['utilisateur'];
        $mdp         = $_POST['mdp'];

        if ($utilisateur == "admin" && $mdp == "pass") {
            echo "Authentification réussie ! Bienvenue $utilisateur 🎉";
        } else {
            echo "Erreur : utilisateur ou mot de passe incorrect !<br><br>";
            echo "<a href='login.php'>Retour à la page de connexion</a>";
        }
    ?>
</body>
</html>