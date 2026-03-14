<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Activité 6</title>
</head>
<body>
    <h2>Formulaire</h2>
    <form action="traitement.php" method="POST">

        <label>Votre Nom d'utilisateur :</label>
        <input type="text" name="nom"><br><br>

        <label>Votre Mot de Passe :</label>
        <input type="password" name="mdp"><br><br>

        <label>Votre Profession :</label>
        <select name="profession" size="3">
            <option value="Agent immobilier">Agent immobilier</option>
            <option value="Architecte">Architecte</option>
            <option value="Commerce et artisanat">Commerce et artisanat</option>
            <option value="Informatique">Informatique</option>
            <option value="Médecin">Médecin</option>
        </select><br><br>

        <label>Votre Pays :</label>
        <select name="pays">
            <option value="">Votre Choix ...</option>
            <option value="Maroc">Maroc</option>
            <option value="France">France</option>
            <option value="Algérie">Algérie</option>
            <option value="Tunisie">Tunisie</option>
        </select><br><br>

        <label>Votre Sexe :</label>
        <input type="radio" name="sexe" value="M" checked> M
        <input type="radio" name="sexe" value="F"> F<br><br>

        <label>Votre Langue :</label>
        <select name="langue" size="4">
            <option value="Arabe">Arabe</option>
            <option value="Anglais">Anglais</option>
            <option value="Espagnole">Espagnole</option>
            <option value="Français" selected>Français</option>
        </select><br><br>

        <label>Votre Loisir :</label><br>
        <input type="checkbox" name="loisir[]" value="Sport"> Sport
        <input type="checkbox" name="loisir[]" value="Voyage"> Voyage<br>
        <input type="checkbox" name="loisir[]" value="Music"> Music
        <input type="checkbox" name="loisir[]" value="Lecture"> Lecture<br>
        <input type="checkbox" name="loisir[]" value="Internet"> Internet
        <input type="checkbox" name="loisir[]" value="Autre"> Autre<br><br>

        <input type="submit" value="Envoyer">
        <input type="reset" value="Vider">
        <input type="button" value="Rétablir" onclick="this.form.reset()">
    </form>
</body>
</html>