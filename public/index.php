<?php
$base = '';
$pagePublique = true;
require_once __DIR__ . '/../app/fonctions/commun.php';
require_once __DIR__ . '/../app/templates/header.php';
?>
<main>
    <section class="accueil-intro">
        <img src="assets/img/logo_Quizzeo.png" alt="Quizzeo" width="395" height="91">
        <h1>Créez vos quiz, partagez un lien, récupérez les résultats.</h1>
        <p>Quizzeo permet aux écoles et aux entreprises de créer des questionnaires en ligne et d'y faire répondre n'importe qui avec un simple lien.</p>

        <div class="accueil-boutons">
            <?php if (isset($_SESSION['utilisateur'])): ?>
                <a href="dashboard.php" class="btn btn-primary">Mon tableau de bord</a>
                <a href="quiz/jouer.php" class="btn">Rejoindre un quiz</a>
            <?php else: ?>
                <a href="compte/register.php" class="btn btn-primary">Créer un compte</a>
                <a href="compte/login.php" class="btn">Se connecter</a>
            <?php endif; ?>
        </div>
    </section>

    <section class="accueil-roles">
        <article class="quiz-card">
            <h2>École</h2>
            <p>Créez des QCM notés, choisissez les points de chaque question et consultez la note de chaque élève à la fin du quiz.</p>
        </article>
        <article class="quiz-card">
            <h2>Entreprise</h2>
            <p>Créez des questionnaires de satisfaction en QCM ou en réponse libre et voyez le pourcentage de chaque réponse.</p>
        </article>
        <article class="quiz-card">
            <h2>Utilisateur</h2>
            <p>Répondez aux quiz grâce au lien reçu et retrouvez sur votre tableau de bord ceux auxquels vous avez déjà répondu.</p>
        </article>
    </section>

    <section class="historique">
        <h2>Comment ça marche ?</h2>
        <ol class="accueil-etapes">
            <li>Créez votre compte école ou entreprise.</li>
            <li>Ajoutez vos questions et leurs réponses.</li>
            <li>Lancez le quiz et partagez son lien.</li>
            <li>Clôturez le quiz pour voir les résultats.</li>
        </ol>
    </section>
</main>
<?php
require_once __DIR__ . '/../app/templates/footer.php';
?>
