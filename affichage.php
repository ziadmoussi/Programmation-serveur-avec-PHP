<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat Inscription</title>
</head>
<body>
    <?php
        $civilite   = $_POST['civilite'];
        $nom        = $_POST['nom'];
        $prenom     = $_POST['prenom'];
        $email      = $_POST['email'];
        $mdp        = $_POST['mdp'];
        $mdp_confirm = $_POST['mdp_confirm'];

        if ($mdp == $mdp_confirm) {
            echo "<h2>Inscription réussie ! 🎉</h2>";
            echo "<p><strong>Civilité :</strong> $civilite</p>";
            echo "<p><strong>Nom :</strong> $nom</p>";
            echo "<p><strong>Prénom :</strong> $prenom</p>";
            echo "<p><strong>Email :</strong> $email</p>";
        } else {
            echo "<h2>Erreur !</h2>";
            echo "<p>Les mots de passe ne correspondent pas !</p>";
            echo "<a href='inscription.php'>Retour au formulaire</a>";
        }
    ?>
</body>
</html>