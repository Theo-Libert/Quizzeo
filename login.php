<?php
session_start();
?>

<?php require_once __DIR__ . '/templates/header.php'; ?>
<form action="login.php" method="post">
    <label for="email">Email :</label>
    <input type="email" id="email" name="email" required><br>
    <label for="mdp">Mot de passe :</label>
    <input type="password" id="mdp" name="mdp" required><br>
    <button type="submit">Se connecter</button>
</form>
<?php require_once __DIR__ . '/templates/footer.php'; ?>