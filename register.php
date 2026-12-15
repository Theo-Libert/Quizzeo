<?php require_once __DIR__ . '/templates/header.php'; ?>
<form action="register.php" method="post">
    <label for="nom">Nom :</label>
    <input type="text" id="username" name="username" required><br>
    <label for="prenom"></label>
    <label for="email">Email :</label>
    <input type="email" id="email" name="email" required><br>
    <label for="mdp">Mot de passe :</label>
    <input type="password" id="mdp" name="mdp" required><br>
    <label for="mdp2">Confirmez le mot de passe :</label>
    <input type="password" id="mdp2" name="mdp2" required><br>
    <label for="role">Rôle :</label>
    <select name="role" id="role" required>
        <option value="" disabled selected>Choisissez un type de compte</option>
        <option value="ecole">École</option>
        <option value="entreprise">Entreprise</option>
        <option value="user">Autre</option>
    </select><br>
    <input type="submit" value="S'inscrire">
</form>
<?php require_once __DIR__ . '/templates/footer.php'; ?>