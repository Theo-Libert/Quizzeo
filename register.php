<?php
session_start();
$a = random_int(1, 9);
$b = random_int(1, 9);
$_SESSION['captcha'] = $a + $b;

require_once __DIR__ . '/templates/header.php';
?>
<form action="register.php" method="post">
    <label for="nom">Nom :</label>
    <input type="text" id="nom" name="nom" required minlength="2" maxlength="50"><br>
    <label for="prenom">Prenom :</label>
    <input type="text" id="prenom" name="prenom" required minlength="3" maxlength="50"><br>
    <label for="email">Email :</label>
    <input type="email" id="email" name="email" required><br>
    <label for="mdp">Mot de passe :</label>
    <input type="password" id="mdp" name="mdp" required minlength="8"><br>
    <label for="confirmermdp">Confirmez le mot de passe :</label>
    <input type="password" id="confirmermdp" name="confirmermdp" required><br>
    <label for="role">Rôle :</label>
    <select name="role" id="role" required>
        <option value="" disabled selected>Choisissez un type de compte</option>
        <option value="ecole">École</option>
        <option value="entreprise">Entreprise</option>
        <option value="user">Autre</option>
    </select><br>
    <label for="captcha">Combien font <?= $a ?> + <?= $b ?> ?</label>
    <input type="number" id="captcha" name="captcha" required><br>
    <button type="submit">S'inscrire</button>
</form>
<?php require_once __DIR__ . '/templates/footer.php'; ?>