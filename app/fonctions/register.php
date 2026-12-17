<?php
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $erreur = [];

    $nom = trim($_POST['nom']);
    $longueur = strlen($nom);
    if($longueur < 2 || $longueur > 50) {
        $erreur['nom'] = "Le nom doit contenir entre 2 et 50 caractères";
    }
    $prenom = trim($_POST['prenom']);
    $longueur = mb_strlen($prenom);
    if($longueur !== 0 && ($longueur < 3 || $longueur > 50)) {
       $erreur['prenom'] = "Le prénom doit contenir entre 3 et 50 caractères";
    }
    $email = trim($_POST['email']);
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
       $erreur['email'] = "L'email n'est pas valide";
    }
    $mdp = $_POST['mdp'];
    if(strlen($mdp) < 8) {
      $erreur['mdp'] = "Le mot de passe doit contenir au moins 8 caractères";
    }
    $confirmermdp = $_POST['confirmermdp'];
    if($mdp != $confirmermdp) {
      $erreur['confirmermdp'] = "Le mot de passe et la confirmation ne correspondent pas";
    }
    $role = trim($_POST['role']);
    if($role !== 'ecole' && $role !== 'entreprise' && $role !== 'user'){
        $erreur['role'] = "Le type de compte n'est pas valide";
    }
    if($longueur === 0 && $role === 'user'){
        $erreur['prenom'] = "Le nom de l'utilisateur est obligatoire";
    }
    if (!isset($_SESSION['captcha']) || (int) ($_POST['captcha'] ?? 0) !== $_SESSION['captcha']) {
        unset($_SESSION['captcha']);
        $erreur['captcha'] = "Le code de vérification est incorrect";
    }
    unset($_SESSION['captcha']);
    if (empty($erreur)) {
        try {
            $pdo = Database::getConnexion();
            $stmt = $pdo->prepare('SELECT * FROM utilisateur WHERE mail = :mail');
            $stmt->execute(['mail' => $email]);
            $verifmail = $stmt->fetch();
            if ($verifmail !== false) {
                $erreur['email'] = "Compte déjà créé";
            } 
            else {
                $id = uniqid('u_', true); 
                $pdo = Database::getConnexion();
                $stmt = $pdo->prepare(
                    'INSERT INTO utilisateur (id_utilisateur, mail, prenom, nom, mdp, role, compte_actif, date_creation_utilisateur, last_activity)
                    VALUES (:id, :mail, :prenom, :nom, :mdp, :role, 1, NOW(), NOW())'
                );
                $stmt->execute([
                    'id'     => $id,
                    'mail'   => $email,
                    'prenom' => $prenom,
                    'nom'    => $nom,
                    'mdp'    => password_hash($mdp, PASSWORD_DEFAULT),
                    'role'   => $role,
                ]);
                header('Location: login.php');
                exit;
            }
        } 
        catch (PDOException $e) {
            error_log($e->getMessage());
            $erreur['insertion'] = "Une erreur est survenue lors de l'insertion";
        }
    }
    $_SESSION['erreurs'] = $erreur;
    $_SESSION['anciennes_valeurs'] = [
        'nom' => $nom,
        'prenom' => $prenom,
        'role'   => $role,
        'email' => $email,
        'mdp' => $mdp,
        'confirmermdp' => $confirmermdp,
    ];
    header('Location: register.php');
    exit;
}

$erreur = $_SESSION['erreurs'] ?? [];
$old    = $_SESSION['anciennes_valeurs'] ?? [];
unset($_SESSION['erreurs'], $_SESSION['anciennes_valeurs']);
?>