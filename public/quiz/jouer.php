<?php
$base = '../';
require_once __DIR__ . '/../../app/fonctions/commun.php';
require_once __DIR__ . '/../../app/templates/header.php';
?>

<main>
    <h1>Jouer</h1>
    <form class="barre-quizz" id="formQuizz">
        <input type="text" id="champ-lien-quizz" required>
        <button>Rejoindre</button>
    </form>
    <script src="<?= $base ?>assets/js/lien-quizz.js"></script>
</main>


<?php require_once __DIR__ . '/../../app/templates/footer.php'; ?>