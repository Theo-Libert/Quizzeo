<?php
$base = '../';
$pagePublique = true;
require_once __DIR__ . '/../../app/fonctions/commun.php';
require_once __DIR__ . '/../../app/fonctions/register.php';
$a = random_int(1, 9);
$b = random_int(1, 9);
$_SESSION['captcha'] = $a + $b;
require_once __DIR__ . '/../../app/templates/header.php';
?>
<main>
<form class="formulaire" method="post">
    <label for="nom">Nom :</label>
    <input type="text" id="nom" name="nom" value="<?= e($old['nom'] ?? '') ?>" required minlength="2" maxlength="50"><br>
    <?php if(isset($erreur['nom'])): ?>
        <p class="erreur"><?= $erreur['nom'] ?></p>
    <?php endif; ?>

    <label for="prenom">Prénom :</label>
    <input type="text" id="prenom" name="prenom" value="<?= e($old['prenom'] ?? '') ?>" minlength="3" maxlength="50"><br>
    <?php if(isset($erreur['prenom'])): ?>
        <p class="erreur"><?= $erreur['prenom'] ?></p>
    <?php endif; ?>

    <label for="email">Email :</label>
    <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required><br>
    <?php if(isset($erreur['email'])): ?>
        <p class="erreur"><?= $erreur['email'] ?></p>
    <?php endif; ?>

    <label for="mdp">Mot de passe :</label>
    <input type="password" id="mdp" name="mdp" value="<?= e($old['mdp'] ?? '') ?>" required minlength="8"><br>
    <?php if(isset($erreur['mdp'])): ?>
        <p class="erreur"><?= $erreur['mdp'] ?></p>
    <?php endif; ?>
    
    <label for="confirmermdp">Confirmez le mot de passe :</label>
    <input type="password" id="confirmermdp" name="confirmermdp" value="<?= e($old['confirmermdp'] ?? '') ?>" required><br>
    <?php if(isset($erreur['confirmermdp'])): ?>
        <p class="erreur"><?= $erreur['confirmermdp'] ?></p>
    <?php endif; ?>
    
    <label for="role">Rôle :</label>
    <select name="role" id="role" required>
        <option value="" disabled selected>Choisissez un type de compte</option>
        <option value="ecole" <?= ($old['role'] ?? '') === 'ecole' ? 'selected' : '' ?>>École</option>
        <option value="entreprise" <?= ($old['role'] ?? '') === 'entreprise' ? 'selected' : '' ?>>Entreprise</option>
        <option value="user" <?= ($old['role'] ?? '') === 'user' ? 'selected' : '' ?>>Utilisateur</option>
    </select><br>
    <?php if(isset($erreur['role'])): ?>
        <p class="erreur"><?= $erreur['role'] ?></p>
    <?php endif; ?>

    <label for="captcha">Combien font <?= $a ?> + <?= $b ?> ?</label>
    <input type="number" id="captcha" name="captcha" required><br>
    <?php if(isset($erreur['captcha'])): ?>
        <p class="erreur"><?= $erreur['captcha'] ?></p>
    <?php endif; ?>
    
    <button type="submit">S'inscrire</button>
    <?php if(isset($erreur['insertion'])): ?>
        <p class="erreur"><?= $erreur['insertion'] ?></p>
    <?php endif; ?>

</form>
<p>Vous avez déjà un compte ? <a href="login.php">Connectez-vous ici.</a></p>
</main>
<?php require_once __DIR__ . '/../../app/templates/footer.php'; ?>