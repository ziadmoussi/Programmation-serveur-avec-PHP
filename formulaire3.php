<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Activité 3 - Mr/Mme</title>
</head>
<body>
    <h2>Formulaire</h2>
    <form action="resultat3.php" method="POST">
        <label>Nom :</label>
        <input type="text" name="nom" required><br><br>

        <label>Sexe :</label>
        <select name="sexe">
            <option value="Mr">Mr</option>
            <option value="Mme">Mme</option>
        </select><br><br>

        <input type="submit" value="Envoyer">
    </form>
</body>
</html>