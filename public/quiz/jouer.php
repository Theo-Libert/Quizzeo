<?php
$base = '../';
require_once __DIR__ . '/../../app/fonctions/commun.php';
require_once __DIR__ . '/../../app/fonctions/jouer.php';
require_once __DIR__ . '/../../app/templates/header.php';

// Paramètre de l'URL : id du quiz
$id_quiz = $_GET['id'] ?? '';

$erreur = [];

// Recherche du quiz demandé
$quiz = null;
$questions = [];
$question = null;
$numero = 0; // position de la question affichée (1 = première)
$reponses = [];
if ($id_quiz) {
    $pdo = Database::getConnexion();
    $quizRepository = new QuizRepository($pdo);
    $quiz = $quizRepository->trouver($id_quiz);

    $erreur = ValiderQuiz($quiz);

    if (empty($erreur)) {
        $questionRepository = new QuestionRepository($pdo);
        $questions = $questionRepository->listerParQuiz($id_quiz);

        $questions_repondues = getQuestionsRepondues($pdo, $_SESSION['utilisateur']['id'], $id_quiz);
        $nb_repondues = count($questions_repondues);

        if (empty($questions)) {
            $erreur['quiz'] = 'Ce quiz n\'a pas de question.';
        } elseif ($nb_repondues >= count($questions)) {
            $erreur['quiz'] = 'Vous avez déjà répondu à ce quiz.';
        } else {
            $question = $questions[$nb_repondues];
            $numero = $nb_repondues + 1;
            $reponses = getReponses($pdo, $question->getId());
        }
    }
}
?>

<?php if (empty($erreur) && !empty($id_quiz)): ?>

    <main>
        <h1><?= e($quiz->getTitre()) ?></h1>
        <p>Question <?= $numero ?> sur <?= count($questions) ?></p>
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

            <button>Rejoindre</button>
        </form>

        <script src="<?= $base ?>assets/js/lien-quizz.js"></script>
    </main>

<?php endif; ?>

<?php require_once __DIR__ . '/../../app/templates/footer.php'; ?>