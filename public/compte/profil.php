<?php
$base = '../';
require_once __DIR__ . '/../../app/fonctions/commun.php';

if (!isset($_SESSION['utilisateur'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../../app/fonctions/profil.php';
require_once __DIR__ . '/../../app/templates/header.php';
?>
<main>
    <div class="dashboard-header">
        <h1>Changement profil</h1>
        <a href="../dashboard.php" class="btn">Retour au tableau de bord</a>
    </div>

    <?php if ($succes !== ''): ?>
        <p class="succes"><?= e($succes) ?></p>
    <?php endif; ?>

    <form method="post">
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" value="<?= e($old['nom'] ?? $utilisateur['nom']) ?>" required minlength="2" maxlength="50"><br>
        <?php if (isset($erreur['nom'])): ?>
            <p class="erreur"><?= e($erreur['nom']) ?></p>
        <?php endif; ?>

        <label for="prenom">Prénom :</label>
        <input type="text" id="prenom" name="prenom" value="<?= e($old['prenom'] ?? $utilisateur['prenom'] ?? '') ?>" minlength="3" maxlength="50"><br>
        <?php if (isset($erreur['prenom'])): ?>
            <p class="erreur"><?= e($erreur['prenom']) ?></p>
        <?php endif; ?>

        <label for="email">Adresse mail :</label>
        <input type="email" id="email" name="email" value="<?= e($old['email'] ?? $utilisateur['mail']) ?>" required><br>
        <?php if (isset($erreur['email'])): ?>
            <p class="erreur"><?= e($erreur['email']) ?></p>
        <?php endif; ?>

        <label for="mdp">Nouveau mot de passe (laisser vide pour ne pas changer le mot de passe) :</label>
        <input type="password" id="mdp" name="mdp" minlength="8"><br>
        <?php if (isset($erreur['mdp'])): ?>
            <p class="erreur"><?= e($erreur['mdp']) ?></p>
        <?php endif; ?>

        <label for="confirmermdp">Confirmez le nouveau mot de passe :</label>
        <input type="password" id="confirmermdp" name="confirmermdp"><br>
        <?php if (isset($erreur['confirmermdp'])): ?>
            <p class="erreur"><?= e($erreur['confirmermdp']) ?></p>
        <?php endif; ?>

        <button type="submit" class="btn">Enregistrer</button>
        <?php if (isset($erreur['modification'])): ?>
            <p class="erreur"><?= e($erreur['modification']) ?></p>
        <?php endif; ?>
    </form>
</main>
<?php require_once __DIR__ . '/../../app/templates/footer.php'; ?>
