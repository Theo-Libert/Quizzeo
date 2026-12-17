<?php
const MAX_QUESTIONS = 50;

$utilisateur = $_SESSION['utilisateur'] ?? null;

if ($utilisateur['role'] !== 'ecole' && $utilisateur['role'] !== 'entreprise') {
    header('Location: ../index.php');
    exit;
}

$pdo = Database::getConnexion();
$quizRepository     = new QuizRepository($pdo);
$questionRepository = new QuestionRepository($pdo);

$idQuiz = $_GET['id'] ?? '';
if (!is_string($idQuiz)) {
    $idQuiz = '';
}
$quiz = $quizRepository->trouver($idQuiz);

if ($quiz === null || $quiz->getIdUtilisateur() !== $utilisateur['id']) {
    header('Location: ../dashboard.php');
    exit;
}

$enEcriture = $quiz->getEtat() === 'en_ecriture';
$adresse = 'modifier.php?id=' . urlencode($quiz->getId());
$adresse = 'modifier.php?id=' . urlencode($quiz->getId());

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'changer_etat') {
        if ($enEcriture) {
            if ($questionRepository->compter($quiz->getId()) === 0) {
                $_SESSION['erreurs'] = ['etat' => 'Ajoute au moins une question avant de lancer le quiz.'];
                header('Location: ' . $adresse);
                exit;
            }

            $sansReponse = $questionRepository->listerSansReponse($quiz->getId());
            if (count($sansReponse) > 0) {
                $_SESSION['erreurs'] = ['etat' => 'Des questions n\'ont aucune réponse : n° ' . implode(', ', $sansReponse) . '.'];
                header('Location: ' . $adresse);
                exit;
            }
        }

        try {
            $quizRepository->passerEtatSuivant($quiz);
        } catch (PDOException $e) {
            error_log($e->getMessage());
        }
        header('Location: ' . $adresse);
        exit;
    }
    if (!$enEcriture) {
        header('Location: ' . $adresse);
        exit;
    }
    if ($action === 'supprimer') {
        $idQuestion = filter_var($_POST['id_question'] ?? '', FILTER_VALIDATE_INT);
        if ($idQuestion !== false) {
            try {
                $questionRepository->supprimer($idQuestion, $quiz->getId());
            } catch (PDOException $e) {
                error_log($e->getMessage());
            }
        }
        header('Location: ' . $adresse);
        exit;
    }
    
    $erreur = [];

    $titreQuestion = trim($_POST['titre_question'] ?? '');
    if (mb_strlen($titreQuestion) === 0 || mb_strlen($titreQuestion) > 255) {
        $erreur['titre_question'] = 'La question doit être comprise entre 1 et 255 caractères.';
    }

    $points = $_POST['points'] ?? '';
    if ($utilisateur['role'] === 'entreprise') {
        $points = 1;
    }
    $pointsValides = filter_var($points, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($pointsValides === false) {
        $erreur['points'] = 'Le nombre de points doit être un entier supérieur à 0.';
    }

    if ($questionRepository->compter($quiz->getId()) >= MAX_QUESTIONS) {
        $erreur['limite'] = 'Un quiz ne peut pas contenir plus de ' . MAX_QUESTIONS . ' questions.';
    }

    if (count($erreur) === 0) {
        try {
            $questionRepository->ajouter($quiz->getId(), $titreQuestion, $pointsValides);
            header('Location: ' . $adresse);
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erreur['insertion'] = "Une erreur est survenue lors de l'ajout de la question.";
        }
    }

    $_SESSION['erreurs'] = $erreur;
    $_SESSION['anciennes_valeurs'] = [
        'titre_question' => $titreQuestion,
        'points'         => $_POST['points'] ?? '',
    ];
    header('Location: ' . $adresse);
    exit;
}

$erreur = $_SESSION['erreurs'] ?? [];
$old    = $_SESSION['anciennes_valeurs'] ?? [];
unset($_SESSION['erreurs'], $_SESSION['anciennes_valeurs']);

$questions   = $questionRepository->listerParQuiz($quiz->getId());
$nbQuestions = count($questions);
