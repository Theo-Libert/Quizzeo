<?php
require_once __DIR__ . '/templates/header.php';
?>

<!-- Code HTML -->
<h1>Jouer</h1>
<form class="barre-quizz" id="formQuizz">
    <input type="text" id="champ-lien-quizz" required>
    <button>Rejoindre</button>
</form>
<script src="scripts/lien-quizz.js"></script>
<?php

require_once __DIR__ . '/templates/footer.php';
?>