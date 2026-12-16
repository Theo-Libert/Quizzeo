<?php
const MAX_REPONSES = 8;

$utilisateur = $_SESSION['utilisateur'] ?? null;
if ($utilisateur === null || ($utilisateur['role'] !== 'ecole' && $utilisateur['role'] !== 'entreprise')) {
    header('Location: ../index.php');
    exit;
}

$pdo = Database::getConnexion();
$quizRepository     = new QuizRepository($pdo);
$questionRepository = new QuestionRepository($pdo);
$reponseRepository  = new ReponseRepository($pdo);

$idQuestion = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
$question = $idQuestion === false ? null : $questionRepository->trouver($idQuestion);
$quiz = $question === null ? null : $quizRepository->trouver($question->getIdQuiz());

if ($quiz === null
    || $quiz->getIdUtilisateur() !== $utilisateur['id']
    || $quiz->getEtat() !== 'en_ecriture') {
    header('Location: ../dashboard.php');
    exit;
}

$adresse = 'question.php?id=' . $question->getId();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $erreur = [];
    $reponses = [];
    $titresVus = [];
    $saisie = $_POST['reponse'] ?? [];
    $index = 0;
    $nbSelectionnees = 0;
    $nblibres = 0;
    for ($i = 1; $i <= MAX_REPONSES; $i++) {
        $r = $saisie[$i] ?? [];
        if (!isset($r['actif'])) {
            continue;
        }
        $titre = trim((string) ($r['titre'] ?? ''));
        $type  = (int) ($r['type'] ?? ReponseRepository::TYPE_CHOIX);
        $bonne = isset($r['bonne']);

        if ($type !== ReponseRepository::TYPE_CHOIX && $type !== ReponseRepository::TYPE_LIBRE) {
            $erreur[$i] = 'Type de réponse invalide.';
            continue;
        }
        if ($type !== ReponseRepository::TYPE_LIBRE && (mb_strlen($titre) === 0 || mb_strlen($titre) > 255)) {
            $erreur[$i] = 'La réponse doit être comprise entre 1 et 255 caractères.';
            continue;
        }
        if ($type === ReponseRepository::TYPE_LIBRE) {
            $bonne = true;
            $nbSelectionnees++;
            $nblibres++;
        }
        if ($titre !== '') {
            $cle = mb_strtolower($titre);
            if (isset($titresVus[$cle])) {
                $erreur[$i] = 'Cette réponse est identique à la réponse ' . $titresVus[$cle] . '.';
                continue;
            }
            $titresVus[$cle] = $i;
        }
        $index++;
        $reponses[] = ['index' => $index, 'titre' => $titre, 'type' => $type, 'bonne' => $bonne];
    }

    if (count($erreur) === 0) {
        $nbBonnes = 0;
        foreach ($reponses as $r) {
            if ($r['bonne']) {
                $nbBonnes++;
            }
        }
        if(count($reponses) === 1 && $nblibres !== 1){
            $erreur['global'] = 'Une question doit avoir au moins deux réponses.';
        }
        if (count($reponses) > 0 && $nbBonnes === 0) {
            $erreur['global'] = 'Cochez au moins une bonne réponse.';
        }
        if($nblibres > 1){
            $erreur['global'] = 'Une question ne peut pas avoir plusieurs réponses libres.';
        }
    }

    if (count($erreur) === 0) {
        try {
            $reponseRepository->remplacer($question->getId(), $reponses);
            header('Location: modifier.php?id=' . urlencode($quiz->getId()));
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erreur['global'] = "Une erreur est survenue lors de l'enregistrement.";
        }
    }

    $_SESSION['erreurs'] = $erreur;
    $_SESSION['anciennes_valeurs'] = $saisie;
    header('Location: ' . $adresse);
    exit;
}

$erreur = $_SESSION['erreurs'] ?? [];
$old    = $_SESSION['anciennes_valeurs'] ?? null;
unset($_SESSION['erreurs'], $_SESSION['anciennes_valeurs']);

$lignes = [];
if ($old !== null) {
    for ($i = 1; $i <= MAX_REPONSES; $i++) {
        $r = $old[$i] ?? [];
        $lignes[$i] = [
            'actif' => isset($r['actif']),
            'titre' => (string) ($r['titre'] ?? ''),
            'type'  => (int) ($r['type'] ?? ReponseRepository::TYPE_CHOIX),
            'bonne' => isset($r['bonne']),
        ];
    }
} else {
    $existantes = $reponseRepository->listerParQuestion($question->getId());
    foreach ($existantes as $r) {
        $lignes[(int) $r['index_reponse']] = [
            'actif' => true,
            'titre' => $r['titre_reponse'],
            'type'  => (int) $r['type_reponse'],
            'bonne' => (bool) $r['bonne_reponse'],
        ];
    }
    for ($i = 1; $i <= MAX_REPONSES; $i++) {
        $lignes[$i] ??= ['actif' => false, 'titre' => '', 'type' => ReponseRepository::TYPE_CHOIX, 'bonne' => false];
    }
    ksort($lignes);
}
