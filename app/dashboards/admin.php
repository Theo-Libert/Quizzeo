<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['toggle_user_id'])) {
        toggleStatutUtilisateur($pdo, $_POST['toggle_user_id']);
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
    if (isset($_POST['toggle_quiz_id'])) {
        toggleStatutQuiz($pdo, $_POST['toggle_quiz_id']);
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}
$AllUtilisateur = getAllUtilisateurs($pdo);
$AllQuizz = getAllquiz($pdo);

?>