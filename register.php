<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S'inscrire</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php import('header.php'); ?>
    <main>
        <form action="register.php" method="post">
            <label for="username">Nom d'utilisateur :</label>
            <input type="text" id="username" name="username" required><br>
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required><br>
            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required><br>
            <select name="role" id="role">
                <option value="" disabled selected>Choisissez un rôle</option>
                <option value="user">Utilisateur</option>
                <option value="ecole">École</option>
                <option value="entreprise">Entreprise</option>
            </select><br>
            <?php if(select('role') == 'ecole'): ?>
                <label for="school_name">Nom de l'école :</label>
                <input type="text" id="school_name" name="school_name" required><br>
            <?php elseif(select('role') == 'entreprise'): ?>
                <label for="company_name">Nom de l'entreprise :</label>
                <input type="text" id="company_name" name="company_name" required><br>
            <input type="submit">
    </main>
    <?php import('footer.php'); ?>
</body>
</html>