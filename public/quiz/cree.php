<?php
$base = '../';
require_once __DIR__ . '/../../app/fonctions/commun.php';
require_once __DIR__ . '/../../app/fonctions/creer.php';
require_once __DIR__ . '/../../app/templates/header.php';
?>
<main>

<!-- Code HTML -->
<h1>Créer un quiz</h1>

<form class="formulaire" method="POST">
    <label for="titre_quiz">Titre du quiz</label>
    <input type="text" id="titre_quiz" name="titre_quiz" value="<?= e($old['titre_quiz'] ?? '') ?>" required>
    <?php if(isset($erreur['titre_quiz'])): ?>
        <p class="erreur"><?= $erreur['titre_quiz'] ?></p>
    <?php endif; ?>
    <button type="submit">Créer le quiz</button>
</form>
</main>
<?php
require_once __DIR__ . '/../../app/templates/footer.php';
?>