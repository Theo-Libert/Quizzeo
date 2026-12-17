<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= $base ?>assets/css/variables.css">
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
    <title>Quizzeo</title>
</head>
<body>
    <div class="conteneur-profil">
        <header>
            <a href="<?= $base ?>index.php">
                <img class="logo_quizzeo" src="<?= $base ?>assets/img/logo_Quizzeo.png" alt="Quizzeo" width="170" height="40">
            </a>
            <?php $role = $_SESSION['utilisateur']['role'] ?? ''; ?>
            <a class="texte-entete" href="<?= $base ?>index.php">Accueil</a>
            <?php if ($role !== ''): ?>
                <a class="texte-entete" href="<?= $base ?>dashboard.php">Tableau de bord</a>
            <?php endif; ?>
            <?php if ($role === 'ecole' || $role === 'entreprise'): ?>
                <a class="texte-entete" href="<?= $base ?>quiz/cree.php">Créer un quiz</a>
            <?php endif; ?>
            <?php if ($role === 'user'): ?>
                <a class="texte-entete" href="<?= $base ?>quiz/jouer.php">Jouer</a>
            <?php endif; ?>
            <div class="menu-utilisateur">
                <img id="boutonProfil" class="image-utilisateur" src="<?= $base ?>assets/img/user.png" alt="Profil utilisateur" width="30" height="30">
                <ul id="menuDeroulant" class="menu-deroulant">
                    <?php if ($role === ''): ?>
                        <li><a class="inscription" href="<?= $base ?>compte/register.php">Inscription</a></li>
                        <li><a class="connexion" href="<?= $base ?>compte/login.php">Connexion</a></li>
                    <?php else: ?>
                        <li class="menu-nom"><?= e(trim(($_SESSION['utilisateur']['prenom'] ?? '') . ' ' . $_SESSION['utilisateur']['nom'])) ?></li>
                        <?php if ($role !== 'admin'): ?>
                            <li><a class="connexion" href="<?= $base ?>compte/profil.php">Mon profil</a></li>
                        <?php endif; ?>
                        <li><a class="deconnexion" href="<?= $base ?>compte/logout.php">Déconnexion</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </header>
    </div>
    <script src="<?= $base ?>assets/js/menu-login-script.js"></script>
