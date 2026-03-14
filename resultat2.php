<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat</title>
</head>
<body>
    <?php
        $a = $_POST['a'];

        echo "<h2>Table de multiplication de $a :</h2>";

        for ($i = 1; $i <= 9; $i++) {
            echo "$a x $i = " . ($a * $i) . "<br>";
        }
    ?>
</body>
</html>