<?php
require_once __DIR__ . '/fonctions.php';

$erreur = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur['email'] = "L'email n'est pas valide";
    }

    $mdp = $_POST['mdp'] ?? '';
    if ($mdp === '') {
        $erreur['mdp'] = "Le mot de passe est obligatoire";
    }

    if (!isset($_SESSION['captcha']) || (int) ($_POST['captcha'] ?? 0) !== $_SESSION['captcha']) {
        $erreur['captcha'] = "Le code de vérification est incorrect";
    }
    unset($_SESSION['captcha']);
    if (count($erreur) === 0) {
    try {
        $utilisateur = Utilisateur::connecter($email, $mdp);

        if ($utilisateur === null) {
            $erreur['connexion'] = "Email ou mot de passe incorrect, ou compte désactivé";
        } else {
            session_regenerate_id(true);
            $_SESSION['utilisateur'] = [
                'id'   => $utilisateur->getId(),
                'nom'  => $utilisateur->getNom(),
                'role' => $utilisateur->getRole(),
            ];
            header('Location: ../dashboard.php');
            exit;
        }
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $erreur['connexion'] = "Une erreur est survenue, réessaie plus tard";
    }
}

}