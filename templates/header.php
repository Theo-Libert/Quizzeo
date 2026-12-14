<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Quizzeo</title>
</head>
<body>
    <div class="conteneur-profil">
        <header>
            <a href="index.php">
                <img class="logo_quizzeo" src="src/logo_Quizzeo.png" alt="Quizzeo" width="170" height="40">
            </a>
            <a class="texte-entete" href="index.php">Accueil</a>
            <a class="texte-entete" href="jouer.php">Jouer</a>
            <a class="texte-entete" href="cree.php">Créer</a>
            <div class="menu-utilisateur">
                <img id="boutonProfil" class="image-utilisateur" src="src/user.png" alt="Profil utilisateur" width="30" height="30">
                <ul id="menuDeroulant" class="menu-deroulant">
                    <li><a class="inscription" href="inscription.php">Inscription</a></li>
                    <li><a class="connexion" href="connexion.php">Connexion</a></li>
                </ul>
            </div>
        </header>
    </div>
    <script src="scripts/menu-login-script.js"></script>
    <main>
