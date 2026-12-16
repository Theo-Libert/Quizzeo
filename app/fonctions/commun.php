<?php
session_start();

function e(string $texteHtml): string {
    return htmlspecialchars($texteHtml, ENT_QUOTES, 'UTF-8');
}

require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Utilisateur.php';
require_once __DIR__ . '/../classes/Ecole.php';
require_once __DIR__ . '/../classes/Entreprise.php';
require_once __DIR__ . '/../classes/Quiz.php';
require_once __DIR__ . '/../classes/Question.php';
require_once __DIR__ . '/../classes/QuizRepository.php';
require_once __DIR__ . '/../classes/QuestionRepository.php';