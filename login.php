<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Activité 4 - Authentification</title>
</head>
<body>
    <h2>Connexion</h2>
    <form action="verification.php" method="POST">
        <label>Utilisateur :</label>
        <input type="text" name="utilisateur" required><br><br>

        <label>Mot de passe :</label>
        <input type="password" name="mdp" required><br><br>

        <input type="submit" value="Se connecter">
    </form>
</body>
</html>