<?php require_once __DIR__ . '/templates/header.php'; ?>
<form action="register.php" method="post">
    <label for="username">Nom d'utilisateur :</label>
    <input type="text" id="username" name="username" required><br>

    <label for="email">Email :</label>
    <input type="email" id="email" name="email" required><br>

    <label for="password">Mot de passe :</label>
    <input type="password" id="password" name="password" required><br>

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