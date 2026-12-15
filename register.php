<?php require_once __DIR__ . '/templates/header.php'; ?>
<form action="register.php" method="post">
    <label for="nom">Nom :</label>
    <input type="text" id="username" name="username" required><br>
    <label for="prenom"></label>
    <label for="email">Email :</label>
    <input type="email" id="email" name="email" required><br>
    <label for="mdp">Mot de passe :</label>
    <input type="password" id="mdp" name="mdp" required><br>
    <label for="confirmermdp">Confirmez le mot de passe :</label>
    <input type="password" id="confirmermdp" name="confirmermdp" required><br>
    <label for="role">Rôle :</label>
    <select name="role" id="role" required>
        <option value="" disabled selected>Choisissez un type de compte</option>
        <option value="ecole">École</option>
        <option value="entreprise">Entreprise</option>
        <option value="user">Autre</option>
    </select><br>
    <button type="submit">S'inscrire</button>
</form>
<?php require_once __DIR__ . '/templates/footer.php'; ?>