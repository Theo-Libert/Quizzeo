<?php
$base = '../';
$pagePublique = true;
require_once __DIR__ . '/../../app/fonctions/commun.php';
require_once __DIR__ . '/../../app/fonctions/login.php';

$a = random_int(1, 9);
$b = random_int(1, 9);
$_SESSION['captcha'] = $a + $b;
?>

<?php require_once __DIR__ . '/../../app/templates/header.php'; ?>
<main>
<form class="formulaire" action="login.php" method="post">
    <label for="email">Email :</label>
    <input type="email" id="email" name="email" value="<?= e($email) ?>" required><br>
    <?php if (isset($erreur['email'])): ?>
        <p class="erreur"><?= e($erreur['email']) ?></p>
    <?php endif; ?>

    <label for="mdp">Mot de passe :</label>
    <input type="password" id="mdp" name="mdp" required><br>
    <?php if (isset($erreur['mdp'])): ?>
        <p class="erreur"><?= e($erreur['mdp']) ?></p>
    <?php endif; ?>

    <label for="captcha">Combien font <?= $a ?> + <?= $b ?> ?</label>
    <input type="number" id="captcha" name="captcha" required><br>
    <?php if (isset($erreur['captcha'])): ?>
        <p class="erreur"><?= e($erreur['captcha']) ?></p>
    <?php endif; ?>

    <?php if (isset($erreur['connexion'])): ?>
        <p class="erreur"><?= e($erreur['connexion']) ?></p>
    <?php endif; ?>
    <button type="submit">Se connecter</button>
</form>
<p>Vous n'avez pas de compte ? <a href="register.php">Inscrivez-vous ici.</a>.</p>
</main>
<?php require_once __DIR__ . '/../../app/templates/footer.php'; ?>