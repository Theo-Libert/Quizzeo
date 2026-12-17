<?php
session_start();

function e(string $texteHtml): string {
    return htmlspecialchars($texteHtml, ENT_QUOTES, 'UTF-8');
}

// Texte affiché pour l'état d'un quiz (en_ecriture, lance, termine)
function libelleEtat(string $etat): string {
    $libelles = [
        'en_ecriture' => "En cours d'écriture",
        'lance'       => 'Lancé',
        'termine'     => 'Terminé',
    ];
    return $libelles[$etat] ?? $etat;
}

require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Utilisateur.php';
require_once __DIR__ . '/../classes/Ecole.php';
require_once __DIR__ . '/../classes/Entreprise.php';
require_once __DIR__ . '/../classes/Quiz.php';
require_once __DIR__ . '/../classes/Question.php';
require_once __DIR__ . '/../classes/QuizRepository.php';
require_once __DIR__ . '/../classes/QuestionRepository.php';
require_once __DIR__ . '/../classes/ReponseRepository.php';

// Toutes les pages demandent la connexion, sauf celles qui mettent
// $pagePublique = true; avant de require_once ce fichier.
if (!isset($pagePublique) && !isset($_SESSION['utilisateur'])) {
    // On retient la page demandée pour y revenir après la connexion
    $_SESSION['retour'] = $_SERVER['REQUEST_URI'];
    header('Location: ' . ($base ?? '') . 'compte/login.php');
    exit();
}
