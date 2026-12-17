<?php
$pdo = Database::getConnexion();
$idUser = $_SESSION['utilisateur']['id'];

$stmt = $pdo->prepare('SELECT nom, prenom, mail FROM utilisateur WHERE id_utilisateur = :id');
$stmt->execute(['id' => $idUser]);
$utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $erreur = [];

    $nom = trim($_POST['nom'] ?? '');
    if (strlen($nom) < 2 || strlen($nom) > 50) {
        $erreur['nom'] = "Le nom doit contenir entre 2 et 50 caractères";
    }

    $prenom = trim($_POST['prenom'] ?? '');
    $longueurPrenom = mb_strlen($prenom);
    if ($longueurPrenom !== 0 && ($longueurPrenom < 3 || $longueurPrenom > 50)) {
        $erreur['prenom'] = "Le prénom doit contenir entre 3 et 50 caractères";
    }

    $email = trim($_POST['email'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur['email'] = "L'email n'est pas valide";
    }

    $mdp = $_POST['mdp'] ?? '';
    $confirmermdp = $_POST['confirmermdp'] ?? '';
    if ($mdp !== '') {
        if (strlen($mdp) < 8) {
            $erreur['mdp'] = "Le mot de passe doit contenir au moins 8 caractères";
        } elseif ($mdp !== $confirmermdp) {
            $erreur['confirmermdp'] = "Le mot de passe et la confirmation ne correspondent pas";
        }
    }

    if (empty($erreur)) {
        try {
            $stmt = $pdo->prepare('SELECT id_utilisateur FROM utilisateur WHERE mail = :mail AND id_utilisateur != :id');
            $stmt->execute(['mail' => $email, 'id' => $idUser]);
            if ($stmt->fetch() !== false) {
                $erreur['email'] = "Cet email est déjà utilisé par un autre compte";
            } else {
                if ($mdp !== '') {
                    $stmt = $pdo->prepare('UPDATE utilisateur SET nom = :nom, prenom = :prenom, mail = :mail, mdp = :mdp WHERE id_utilisateur = :id');
                    $stmt->execute([
                        'nom'    => $nom,
                        'prenom' => $prenom,
                        'mail'   => $email,
                        'mdp'    => password_hash($mdp, PASSWORD_DEFAULT),
                        'id'     => $idUser,
                    ]);
                } else {
                    $stmt = $pdo->prepare('UPDATE utilisateur SET nom = :nom, prenom = :prenom, mail = :mail WHERE id_utilisateur = :id');
                    $stmt->execute([
                        'nom'    => $nom,
                        'prenom' => $prenom,
                        'mail'   => $email,
                        'id'     => $idUser,
                    ]);
                }

                $_SESSION['utilisateur']['nom'] = $nom;
                $_SESSION['utilisateur']['prenom'] = $prenom;
                $_SESSION['succes_profil'] = "Profil mis à jour avec succès !";
                header('Location: profil.php');
                exit;
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erreur['modification'] = "Une erreur est survenue lors de la mise à jour";
        }
    }

    $_SESSION['erreurs'] = $erreur;
    $_SESSION['anciennes_valeurs'] = [
        'nom'    => $nom,
        'prenom' => $prenom,
        'email'  => $email,
    ];
    header('Location: profil.php');
    exit;
}

$erreur = $_SESSION['erreurs'] ?? [];
$old    = $_SESSION['anciennes_valeurs'] ?? [];
$succes = $_SESSION['succes_profil'] ?? '';
unset($_SESSION['erreurs'], $_SESSION['anciennes_valeurs'], $_SESSION['succes_profil']);
