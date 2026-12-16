<?php
$base = '../';
require_once __DIR__ . '/../../app/fonctions/commun.php';
require_once __DIR__ . '/../../app/classes/ReponseRepository.php';
require_once __DIR__ . '/../../app/classes/Utilisateur.php';
require_once __DIR__ . '/../../app/fonctions/question.php';
require_once __DIR__ . '/../../app/templates/header.php';
$role->getRole($utilisateur['role']);
?>
<main>
    <p><a href="modifier.php?id=<?= urlencode($quiz->getId()) ?>">&larr; Retour au quiz</a></p>
    <h1><?= e($question->getTitre()) ?></h1>
    <h2>Réponses (max. <?= MAX_REPONSES ?>)</h2>

    <?php if (isset($erreur['global'])): ?>
        <p class="erreur"><?= e($erreur['global']) ?></p>
    <?php endif; ?>

    <form method="POST">
        <?php foreach ($lignes as $i => $l): ?>
            <fieldset>
                <legend>Réponse <?= $i ?></legend>

                <label>
                    <input type="checkbox" name="reponse[<?= $i ?>][actif]" value="1"
                           <?= $l['actif'] ? 'checked' : '' ?>>
                    Utiliser cette réponse
                </label>

                <label for="titre_<?= $i ?>">Contenu de la réponse</label>
                <input type="text" id="titre_<?= $i ?>" name="reponse[<?= $i ?>][titre]"
                       maxlength="255" value="<?= e($l['titre']) ?>">
                <?php if($utilisateur['role'] === 'entreprise'): ?>
                    <label for="type_<?= $i ?>">Type de réponse</label>
                    <select id="type_<?= $i ?>" name="reponse[<?= $i ?>][type]">
                        <option value="<?= ReponseRepository::TYPE_CHOIX ?>"
                            <?= $l['type'] === ReponseRepository::TYPE_CHOIX ? 'selected' : '' ?>>Case à cocher</option>
                        <option value="<?= ReponseRepository::TYPE_LIBRE ?>"
                            <?= $l['type'] === ReponseRepository::TYPE_LIBRE ? 'selected' : '' ?>>Réponse libre</option>
                    </select>
                <?php endif; ?>

                <label>
                    <input type="checkbox" name="reponse[<?= $i ?>][bonne]" value="1"
                           <?= $l['bonne'] ? 'checked' : '' ?>>
                    Bonne réponse
                </label>

                <?php if (isset($erreur[$i])): ?>
                    <p class="erreur"><?= e($erreur[$i]) ?></p>
                <?php endif; ?>
            </fieldset>
        <?php endforeach; ?>

        <button type="submit">Enregistrer les réponses</button>
    </form>
</main>
<?php
require_once __DIR__ . '/../../app/templates/footer.php';
?>
