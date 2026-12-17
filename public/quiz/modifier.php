<?php
$base = '../';
require_once __DIR__ . '/../../app/fonctions/commun.php';
require_once __DIR__ . '/../../app/fonctions/modifier.php';
require_once __DIR__ . '/../../app/templates/header.php';
?>
<main>
    <h1><?= e($quiz->getTitre()) ?></h1>

    <h2>Questions (<?= $nbQuestions ?>/<?= MAX_QUESTIONS ?>)</h2>
    <?php if ($quiz->getEtat() === 'en_ecriture'): ?>
        <form method="POST" onsubmit="return confirm('Lancer le quiz ? Cette action est définitive.');">
            <input type="hidden" name="action" value="changer_etat">
            <button type="submit">Lancer le quiz</button>
            <?php if (isset($erreur['etat'])): ?>
                <p class="erreur"><?= e($erreur['etat']) ?></p>
            <?php endif; ?>
        </form>
    <?php elseif ($quiz->getEtat() === 'lance'): ?>
        <form method="POST" onsubmit="return confirm('Clôturer le quiz ? Cette action est définitive.');">
            <input type="hidden" name="action" value="changer_etat">
            <button type="submit">Clôturer le quiz</button>
        </form>
    <?php else: ?>
        <p>Quiz clôturé</p>
    <?php endif; ?>

    <?php if ($nbQuestions === 0): ?>
        <p>Aucune question pour le moment.</p>
    <?php else: ?>
        <ol class="liste-questions">
            <?php foreach ($questions as $question): ?>
                <li>
                    <?php if ($enEcriture): ?>
                        <a href="question.php?id=<?= $question->getId() ?>"><?= e($question->getTitre()) ?></a>
                    <?php else: ?>
                        <?= e($question->getTitre()) ?>
                    <?php endif; ?>
                    (<?= $question->getPoints() ?> pt)
                    <?php if ($enEcriture): ?>
                        <form method="POST" onsubmit="return confirm('Supprimer cette question et ses réponses ?');">
                            <input type="hidden" name="action" value="supprimer">
                            <input type="hidden" name="id_question" value="<?= $question->getId() ?>">
                            <button type="submit">Supprimer la question</button>
                        </form>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>

    <?php if ($enEcriture): ?>
        <?php if (isset($erreur['limite'])): ?>
            <p class="erreur"><?= e($erreur['limite']) ?></p>
        <?php endif; ?>
        <?php if (isset($erreur['insertion'])): ?>
            <p class="erreur"><?= e($erreur['insertion']) ?></p>
        <?php endif; ?>

        <?php if ($nbQuestions < MAX_QUESTIONS): ?>
            <h2>Ajouter une question</h2>
            <form class="formulaire" method="POST">
                <label for="titre_question">Question</label>
                <input type="text" id="titre_question" name="titre_question" maxlength="255"
                    value="<?= e($old['titre_question'] ?? '') ?>" required>
                <?php if (isset($erreur['titre_question'])): ?>
                    <p class="erreur"><?= e($erreur['titre_question']) ?></p>
                <?php endif; ?>

                <?php if ($utilisateur['role'] === 'ecole'): ?>
                    <label for="points">Points</label>
                    <input type="number" id="points" name="points" min="1"
                        value="<?= e((string) ($old['points'] ?? 1)) ?>" required>
                    <?php if (isset($erreur['points'])): ?>
                        <p class="erreur"><?= e($erreur['points']) ?></p>
                    <?php endif; ?>
                <?php endif; ?>

                <button type="submit">Ajouter la question</button>
            </form>
        <?php else: ?>
            <p>Limite de <?= MAX_QUESTIONS ?> questions atteinte.</p>
        <?php endif; ?>
    <?php endif; ?>
</main>
<?php
require_once __DIR__ . '/../../app/templates/footer.php';
?>