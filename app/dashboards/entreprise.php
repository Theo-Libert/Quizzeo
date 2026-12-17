<?php
$mesQuiz = getMesQuiz($pdo, $_SESSION['utilisateur']['id']);
?>
<main class="dashboard-container">
    <script src="<?= $base ?>assets/js/copier-lien.js" defer></script>
    <div class="dashboard-header">
        <h1>Espace Entreprise |Q-U\I/Z\Z/E-O| Questionnaires de satisfaction</h1>
        <a href="quiz/cree.php" class="btn btn-primary">+ Nouveau Questionnaire</a>
    </div>
    <section class="quiz-grid">
        <?php foreach ($mesQuiz as $quiz): ?>
            <article class="quiz-card">
                <h2><?= e($quiz['titre_quiz']) ?></h2>
                <p>Statut : <strong><?= e(libelleEtat($quiz['etat_quiz'])) ?></strong></p>
                <p>Nombre réponses : <strong><?= $quiz['nb_reponses'] ?></strong></p>

                <?php if (!$quiz['quiz_actif']): ?>
                    <p class="alerte-rouge">Désactivé par l'administrateur</p>
                <?php endif; ?>
                <button type="button" class="copier-lien" data-lien="./quiz/jouer.php?id=<?= e($quiz['id_quiz']) ?>">
                    Copier le lien
                </button>
                <a href="quiz/resultats.php?id=<?= e($quiz['id_quiz']) ?>" class="btn">Voir les résultats</a>
                <a href="quiz/modifier.php?id=<?= e($quiz['id_quiz']) ?>" class="btn">Modifier quiz</a>
                <?php if ($quiz['etat_quiz'] === 'termine'): ?>
                    <h3>Participants :</h3>
                    <?php $participants = getParticipants($pdo, $quiz['id_quiz']); ?>
                    <p>
                        <?php foreach ($participants as $p): ?>
                            <span><?= e($p['nom'] . ' ' . $p['prenom']) ?></span>,
                        <?php endforeach; ?>
                    </p>

                    <h3>Statistiques des réponses (QCM) :</h3>
                    <?php $stats = getPourcentagesReponses($pdo, $quiz['id_quiz']); ?>
                    <ul>
                        <?php foreach ($stats as $s): ?>
                            <li>
                                <strong><?= e($s['titre_question']) ?></strong> —
                                <?= e($s['titre_reponse']) ?> :
                                <strong><?= $s['pourcentage'] ?>%</strong>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </section>
</main>