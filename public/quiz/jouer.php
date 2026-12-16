<?php
$base = '../';
require_once __DIR__ . '/../../app/fonctions/commun.php';
require_once __DIR__ . '/../../app/fonctions/jouer.php';
require_once __DIR__ . '/../../app/templates/header.php';

// Paramètres de l'URL : id du quiz et numéro de la question
$id_quiz = $_GET['id'] ?? '';
$page_quiz = (int) ($_GET['page'] ?? 1);

$erreur = [];

// Recherche du quiz demandé
$quiz = null;
$questions = [];
$question = null;
$reponses = [];
if ($id_quiz) {
    $pdo = Database::getConnexion();
    $quizRepository = new QuizRepository($pdo);
    $quiz = $quizRepository->trouver($id_quiz);

    $erreur = ValiderQuiz($quiz);

    if (empty($erreur)) {
        $questionRepository = new QuestionRepository($pdo);
        $questions = $questionRepository->listerParQuiz($id_quiz);

        // La page commence à 1, le tableau à 0
        if (isset($questions[$page_quiz - 1])) {
            $question = $questions[$page_quiz - 1];
            $reponses = getReponses($pdo, $question->getId());
        } else {
            $erreur['page'] = 'Cette question n\'existe pas.';
        }
    }
}
?>

<?php if (empty($erreur) && !empty($id_quiz)): ?>

    <main>
        <h1><?= e($quiz->getTitre()) ?></h1>
        <p>Question <?= $page_quiz ?> sur <?= count($questions) ?></p>
        <h2><?= e($question->getTitre()) ?></h2>

        <?php if (empty($reponses)): ?>
            <p>Cette question n'a pas de réponse.</p>
        <?php else: ?>
            <form method="POST">
                <?php foreach ($reponses as $reponse): ?>
                    <?php if ((int) $reponse['type_reponse'] === 1): ?>
                        <input type="text" name="libre[<?= $reponse['id_reponse'] ?>]" maxlength="1500">
                    <?php else: ?>
                        <label>
                            <input type="checkbox" name="reponses[]" value="<?= $reponse['id_reponse'] ?>">
                            <?= e($reponse['titre_reponse']) ?>
                        </label>
                    <?php endif; ?>
                <?php endforeach; ?>

                <button type="submit">Valider</button>
            </form>
        <?php endif; ?>
    </main>

<?php else: ?>

    <!-- Pas de quiz : champ pour coller un lien ou un id -->
    <main>
        <h1>Jouer</h1>

        <form class="barre-quizz" id="formQuizz">
            <input type="text" id="champ-lien-quizz" required>
            <?php if (isset($erreur['quiz'])): ?>
                <p class="erreur"><?= e($erreur['quiz']) ?></p>
            <?php endif; ?>
            <?php if (isset($erreur['page'])): ?>
                <p class="erreur"><?= e($erreur['page']) ?></p>
            <?php endif; ?>

            <button>Rejoindre</button>
        </form>

        <script src="<?= $base ?>assets/js/lien-quizz.js"></script>
    </main>

<?php endif; ?>

<?php require_once __DIR__ . '/../../app/templates/footer.php'; ?>