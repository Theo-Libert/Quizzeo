<?php require_once __DIR__ . '/templates/header.php'; ?>
<form action="register.php" method="post">
    <label for="username">Nom d'utilisateur :</label>
    <input type="text" id="username" name="username" required><br>

    <label for="email">Email :</label>
    <input type="email" id="email" name="email" required><br>

    <label for="password">Mot de passe :</label>
    <input type="password" id="password" name="password" required><br>

    <label for="role">Rôle :</label>
    <select name="role" id="role" required>
        <option value="" disabled selected>Choisissez un rôle</option>
        <option value="user">Utilisateur</option>
        <option value="ecole">École</option>
        <option value="entreprise">Entreprise</option>
    </select><br>

    <div id="champ-ecole" hidden>
        <label for="school_name">Nom de l'école :</label>
        <input type="text" id="school_name" name="school_name" disabled><br>
    </div>

    <div id="champ-entreprise" hidden>
        <label for="company_name">Nom de l'entreprise :</label>
        <input type="text" id="company_name" name="company_name" disabled><br>
    </div>

    <input type="submit" value="S'inscrire">
</form>

<script>
const role = document.getElementById('role');
const blocs = {
    ecole: { bloc: document.getElementById('champ-ecole'), input: document.getElementById('school_name') },
    entreprise: { bloc: document.getElementById('champ-entreprise'), input: document.getElementById('company_name') }
};

role.addEventListener('change', () => {
    for (const [valeur, { bloc, input }] of Object.entries(blocs)) {
        const actif = role.value === valeur;
        bloc.hidden = !actif;
        input.disabled = !actif;
        input.required = actif;
    }
});
</script>
<?php require_once __DIR__ . '/templates/footer.php'; ?>