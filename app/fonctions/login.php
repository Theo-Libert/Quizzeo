<?php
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
    if (empty($erreur)) {
    try {
        $pdo = Database::getConnexion();
        $stmt = $pdo->prepare('SELECT * FROM utilisateur WHERE mail = :mail');
        $stmt->execute(['mail' => $email]);
        $utilisateur = $stmt->fetch();

        if (
            $utilisateur === false
            || !password_verify($mdp, $utilisateur['mdp'])
            || !$utilisateur['compte_actif']
        ) {
            $erreur['connexion'] = "Email ou mot de passe incorrect, ou compte désactivé";
        } else {
            $stmt = $pdo->prepare('UPDATE utilisateur SET last_activity = NOW() WHERE id_utilisateur = :id');
            $stmt->execute(['id' => $utilisateur['id_utilisateur']]);

            session_regenerate_id(true);
            $_SESSION['utilisateur'] = [
                'id'   => $utilisateur['id_utilisateur'],
                'nom'  => $utilisateur['nom'],
                'prenom' => $utilisateur['prenom'],
                'role' => $utilisateur['role'],
            ];
            // Retour à la page d'où on vient, sinon dashboard
            $retour = $_SESSION['retour'] ?? '../dashboard.php';
            unset($_SESSION['retour']);
            header('Location: ' . $retour);
            exit;
        }
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $erreur['connexion'] = "Une erreur est survenue, réessayez plus tard";
    }
}

}