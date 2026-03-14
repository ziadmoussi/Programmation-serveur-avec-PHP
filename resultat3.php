<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat</title>
</head>
<body>
    <?php
        $nom  = $_POST['nom'];
        $sexe = $_POST['sexe'];

        if ($sexe == "Mr") {
            echo "Bonjour Mr $nom";
        } else {
            echo "Bonjour Mme $nom";
        }
    ?>
</body>
</html>