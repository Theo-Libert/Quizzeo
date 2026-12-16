<?php
require_once __DIR__ . '/../classes/Entreprise.php';
$entrepriseObjet = new Entreprise($pdo);
$mesQuiz = $entrepriseObjet->getMesQuiz($_SESSION['id_utilisateur']);
?>
<main class="dashboard-container">
    <div class="dashboard-header">
        <h1>Espace Entreprise |Q-U\I/Z\Z/E-O| Questionnaires de satisfaction</h1>
        <a href="quiz/cree.php" class="btn btn-primary">+ Nouveau Questionnaire</a>
    </div>
    <section class="quiz-grid">
        <?php foreach ($mesQuiz as $quiz): ?>
            <article class="quiz-card">
                <h2><?= htmlspecialchars($quiz['titre_quiz']) ?></h2>
                <p>Statut : <strong><?= htmlspecialchars($quiz['etat_quiz']) ?></strong></p>
                <p>Nombre reponses : <strong><?= $quiz['nb_reponses'] ?></strong></p>

                <?php if (!$quiz['quiz_actif']): ?>
                    <p class="alerte-rouge">Désactivé par l'administrateur</p>
                <?php endif; ?>

                <button type="button" class="btn-copy" data-lien="quiz/jouer.php?id=<?= $quiz['id_quiz'] ?>">
                    Copier le lien d'accès
                </button>

                <?php if ($quiz['etat_quiz'] === 'termine'): ?>
                    <h3>Participants :</h3>
                    <?php $participants = $entrepriseObjet->getParticipants($quiz['id_quiz']); ?>
                    <p>
                        <?php foreach ($participants as $p): ?>
                            <span><?= htmlspecialchars($p['nom'] . ' ' . $p['prenom']) ?></span>, 
                        <?php endforeach; ?>
                    </p>

                    <h3>Statistiques des réponses (QCM) :</h3>
                    <?php $stats = $entrepriseObjet->getPourcentagesReponses($quiz['id_quiz']); ?>
                    <ul>
                        <?php foreach ($stats as $s): ?>
                            <li>
                                <strong><?= htmlspecialchars($s['titre_question']) ?></strong> — 
                                <?= htmlspecialchars($s['titre_reponse']) ?> : 
                                <strong><?= $s['pourcentage'] ?>%</strong>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </section>
</main>
