<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat</title>
</head>
<body>
    <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $civilite = isset($_POST['civilite']) ? $_POST['civilite'] : '';
            $nom      = isset($_POST['nom'])      ? $_POST['nom']      : '';
            $prenom   = isset($_POST['prenom'])   ? $_POST['prenom']   : '';
            $sexe     = isset($_POST['sexe'])     ? $_POST['sexe']     : '';
            $age      = isset($_POST['age'])      ? $_POST['age']      : '';

            echo "<h2>Informations reçues :</h2>";
            echo "<p><strong>Civilité :</strong> $civilite</p>";
            echo "<p><strong>Nom :</strong> $nom</p>";
            echo "<p><strong>Prénom :</strong> $prenom</p>";
            echo "<p><strong>Sexe :</strong> $sexe</p>";
            echo "<p><strong>Age :</strong> $age ans</p>";
        } else {
            echo "<p>Erreur : Accès direct non autorisé !</p>";
            echo "<a href='exemple1.html'>Retour au formulaire</a>";
        }
    ?>
</body>
</html>