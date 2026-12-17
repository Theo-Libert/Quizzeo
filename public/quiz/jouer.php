<?php
$base = '../';
require_once __DIR__ . '/../../app/fonctions/commun.php';
require_once __DIR__ . '/../../app/fonctions/jouer.php';

// Paramètre de l'URL : id du quiz
$id_quiz = $_GET['id'] ?? '';

$erreur = [];

// Recherche du quiz demandé
$quiz = null;
$questions = [];
$question = null;
$numero = 0; // position de la question affichée (1 = première)
$reponses = [];
$erreur_reponse = '';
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

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $choix = $_POST['reponses'] ?? [];
                $libres = $_POST['libre'] ?? [];
                $a_enregistrer = [];

                // On ne garde que les réponses qui appartiennent à CETTE question
                foreach ($reponses as $reponse) {
                    $id_reponse = (int) $reponse['id_reponse'];
                    if ((int) $reponse['type_reponse'] === 1) {
                        $texte = trim($libres[$id_reponse] ?? '');
                        if ($texte !== '') {
                            $a_enregistrer[] = ['id' => $id_reponse, 'texte' => $texte];
                        }
                    } elseif (in_array($id_reponse, $choix)) {
                        $a_enregistrer[] = ['id' => $id_reponse, 'texte' => null];
                    }
                }

                if (empty($a_enregistrer)) {
                    $erreur_reponse = 'Choisissez ou saisissez au moins une réponse.';
                } else {
                    try {
                        foreach ($a_enregistrer as $ligne) {
                            enregistrerReponse($pdo, $_SESSION['utilisateur']['id'], $ligne['id'], $ligne['texte']);
                        }
                        // Dernière question : retour au dashboard, sinon question suivante
                        if ($numero === count($questions)) {
                            header('Location: ../dashboard.php');
                        } else {
                            header('Location: jouer.php?id=' . $id_quiz);
                        }
                        exit;
                    } catch (PDOException $e) {
                        error_log($e->getMessage());
                        $erreur_reponse = 'Une erreur est survenue lors de l\'enregistrement.';
                    }
                }
            }
        }
    }
}

require_once __DIR__ . '/../../app/templates/header.php';
?>

<?php if (empty($erreur) && !empty($id_quiz)): ?>

    <main>
        <h1><?= e($quiz->getTitre()) ?></h1>
        <p>Question <?= $numero ?> sur <?= count($questions) ?></p>
        <h2><?= e($question->getTitre()) ?></h2>

        <?php if ($erreur_reponse !== ''): ?>
            <p class="erreur"><?= e($erreur_reponse) ?></p>
        <?php endif; ?>

        <?php if (empty($reponses)): ?>
            <p>Cette question n'a pas de réponse.</p>
        <?php else: ?>
            <form method="POST">
                <?php foreach ($reponses as $reponse): ?>
                    <?php if ((int) $reponse['type_reponse'] === 1): ?>
                        <input type="text" name="libre[<?= $reponse['id_reponse'] ?>]" maxlength="1500">
                    <?php else: ?>
                        <label class="choix">
                            <input type="checkbox" name="reponses[]" value="<?= $reponse['id_reponse'] ?>">
                            <?= e($reponse['titre_reponse']) ?>
                        </label>
                    <?php endif; ?>
                <?php endforeach; ?>

                <button type="submit" class="btn-primary">Valider</button>
            </form>
        <?php endif; ?>
    </main>

<?php else: ?>

    <!-- Pas de quiz : champ pour coller un lien ou un id -->
    <main>
        <h1>Jouer</h1>

        <form class="barre-quizz" id="formQuizz">
            <input type="text" id="champ-lien-quizz" placeholder="Collez le lien ou l'identifiant du quiz" required>
            <?php if (isset($erreur['quiz'])): ?>
                <p class="erreur"><?= e($erreur['quiz']) ?></p>
            <?php endif; ?>

            <button class="btn-primary">Rejoindre</button>
        </form>

        <script src="<?= $base ?>assets/js/lien-quizz.js"></script>
    </main>

<?php endif; ?>

<?php require_once __DIR__ . '/../../app/templates/footer.php'; ?>