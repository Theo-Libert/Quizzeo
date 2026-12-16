<?php
$base = '../';
require_once __DIR__ . '/../../app/fonctions/creer.php';
require_once __DIR__ . '/../../app/templates/header.php';
?>
<main>

<!-- Code HTML -->
<h1>Créer un quiz</h1>

<form method="POST">
    <label for="titre_quiz">Titre du quiz</label>
    <input type="text" id="titre_quiz" name="titre_quiz" required>

    <h3>Question 1</h3>
    <input type="text" name="questions[0][titre]" placeholder="Intitulé de la question">

    <select name="questions[0][type]">
        <option value="0">Cases à cocher</option>
        <option value="1">Réponse libre</option>
    </select>

    <input type="number" name="questions[0][points]" value="1" min="1">

    <!-- Réponse 1 -->
    <input type="text" name="questions[0][reponses][0][texte]">
    <input type="checkbox" name="questions[0][reponses][0][bonne]" value="1"> Bonne réponse

    <!-- Réponse 2 -->
    <input type="text" name="questions[0][reponses][1][texte]">
    <input type="checkbox" name="questions[0][reponses][1][bonne]" value="1"> Bonne réponse

    <button type="submit">Créer le quiz</button>
</form>
</main>
<?php
require_once __DIR__ . '/../../app/templates/footer.php';
?>