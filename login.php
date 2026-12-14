<?php
session_start();
?>

<?php require_once __DIR__ . '/templates/header.php'; ?>
<form action="login.php" method="post">
    <label for="email">Email :</label>
    <input type="email" id="email" name="email" required><br>
    <label for="password">Mot de passe :</label>
    <input type="password" id="password" name="password" required><br>
    <input type="submit">
</form>
<?php require_once __DIR__ . '/templates/footer.php'; ?>