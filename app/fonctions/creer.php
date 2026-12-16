<?php
require_once __DIR__ . '/commun.php';
$utilisateur = $_SESSION['utilisateur'] ?? null;

if($utilisateur === null) {
    header('Location: ../index.php');
    exit;
}

if($utilisateur['role'] !== 'ecole' && $utilisateur['role'] !== 'entreprise') {
    header('Location: ../index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $erreur = [];
    $titreQuiz = trim($_POST['titre_quiz'] ?? '');
    if(mb_strlen($titreQuiz) === 0 || mb_strlen($titreQuiz) > 255) {
        $erreur['titre_quiz'] = 'Le titre du quiz doit être compris entre 1 et 255 caractères.';
    }
    if (count($erreur) === 0) {
        try {
            $pdo = Database::getConnexion();
            $id = uniqid('q_', true); 
            $pdo = Database::getConnexion();
            $stmt = $pdo->prepare(
                'INSERT INTO quiz (id_quiz, titre_quiz, quiz_actif, etat_quiz, date_creation_quiz, id_utilisateur)
                VALUES (:id_quiz, :titre_quiz, 1, \'en_ecriture\', NOW(), :id_utilisateur)'
            );
            $stmt->execute([
                'id_quiz'        => $id,
                'titre_quiz'     => $titreQuiz,
                'id_utilisateur' => $utilisateur['id'],
            ]);
            header('Location: modifier.php');
            exit;
        } 
        catch (PDOException $e) {
            error_log($e->getMessage());
            $erreur['insertion'] = "Une erreur est survenue lors de l'insertion";
        }
    }
    $_SESSION['erreurs'] = $erreur;
    $_SESSION['anciennes_valeurs'] = [
        'titre_quiz' => $titreQuiz
    ];
}
    
$erreur = $_SESSION['erreurs'] ?? [];
$old    = $_SESSION['anciennes_valeurs'] ?? [];
unset($_SESSION['erreurs'], $_SESSION['anciennes_valeurs']);