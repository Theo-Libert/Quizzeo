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
$quiz = false;
if ($id_quiz) {
    $pdo = Database::getConnexion();
    $stmt = $pdo->prepare('SELECT * FROM quiz WHERE id_quiz = :id_quiz');
    $stmt->execute(['id_quiz' => $id_quiz]);
    $quiz = $stmt->fetch();

    $erreur = ValiderQuiz($quiz);
}
?>

<?php if (empty($erreur) && !empty($id_quiz)): ?>

    <!-- TODO : Quiz trouvé : afficher la question -->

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