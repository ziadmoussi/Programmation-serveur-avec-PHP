<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Traitement</title>
</head>
<body>
    <?php
        $nom        = $_POST['nom'];
        $mdp        = $_POST['mdp'];
        $profession = $_POST['profession'];
        $pays       = $_POST['pays'];
        $sexe       = $_POST['sexe'];
        $langue     = $_POST['langue'];
        $loisirs    = isset($_POST['loisir']) ? $_POST['loisir'] : [];

        echo "<h2>Informations reçues :</h2>";
        echo "<p><strong>Nom :</strong> $nom</p>";
        echo "<p><strong>Mot de passe :</strong> $mdp</p>";
        echo "<p><strong>Profession :</strong> $profession</p>";
        echo "<p><strong>Pays :</strong> $pays</p>";
        echo "<p><strong>Sexe :</strong> $sexe</p>";
        echo "<p><strong>Langue :</strong> $langue</p>";
        echo "<p><strong>Loisirs :</strong> " . implode(", ", $loisirs) . "</p>";
    ?>
</body>
</html>