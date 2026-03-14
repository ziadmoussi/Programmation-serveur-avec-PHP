<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Activité 5 - Inscription</title>
</head>
<body>
    <h2>Formulaire d'inscription</h2>
    <form action="affichage.php" method="POST">

        <label>Civilité :</label>
        <select name="civilite">
            <option value="Mlle">Mlle</option>
            <option value="Mme">Mme</option>
            <option value="M">M</option>
        </select><br><br>

        <label>Nom :</label>
        <input type="text" name="nom" required><br><br>

        <label>Prénom :</label>
        <input type="text" name="prenom" required><br><br>

        <label>Email :</label>
        <input type="email" name="email" required><br><br>

        <label>Mot de passe :</label>
        <input type="password" name="mdp" required><br><br>

        <label>Confirmation mot de passe :</label>
        <input type="password" name="mdp_confirm" required><br><br>

        <input type="submit" value="Valider l'inscription">
    </form>
</body>
</html>