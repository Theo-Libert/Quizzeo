<?php
$base = '../';
require_once __DIR__ . '/../../app/templates/header.php';
?>

<!-- Code HTML -->
<h1>Jouer</h1>
<form class="barre-quizz" id="formQuizz">
    <input type="text" id="champ-lien-quizz" required>
    <button>Rejoindre</button>
</form>
<script src="<?= $base ?>assets/js/lien-quizz.js"></script>
<?php

require_once __DIR__ . '/../../app/templates/footer.php';
?>