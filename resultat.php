<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat</title>
</head>
<body>
    <?php
        $nom    = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $email  = $_POST['email'];

        echo "Bonjour $nom $prenom, vous email est ..... $email";
    ?>
</body>
</html>