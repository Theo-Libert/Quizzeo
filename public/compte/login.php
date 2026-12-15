<?php
$base = '../';
session_start();
$a = random_int(1, 9);
$b = random_int(1, 9);
$_SESSION['captcha'] = $a + $b;

require_once __DIR__ . '/../../app/templates/header.php';
?>


<?php require_once __DIR__ . '/../../app/templates/header.php'; ?>
<form action="login.php" method="post">
    <label for="email">Email :</label>
    <input type="email" id="email" name="email" required><br>
    <label for="mdp">Mot de passe :</label>
    <input type="password" id="mdp" name="mdp" required><br>
    <label for="captcha">Combien font <?= $a ?> + <?= $b ?> ?</label>
    <input type="number" id="captcha" name="captcha" required><br>
    <button type="submit">Se connecter</button>
</form>
<?php require_once __DIR__ . '/../../app/templates/footer.php'; ?>