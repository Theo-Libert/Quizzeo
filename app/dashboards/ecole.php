<?php
$mesQuiz = getMesQuiz($pdo, $_SESSION['utilisateur']['id']);
?>


<main class="dashboard-container">
   <script src="<?= $base ?>assets/js/copier-lien.js" defer></script>
    <div class="dashboard-header">
        <h1>Espace École |Q-U\I/Z\Z/E-O| Mes Évaluations</h1>
        <a href="quiz/cree.php" class="btn btn-primary">+ Nouveau Quiz</a>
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
                    <button type="button" class="copier-lien" data-lien="./quiz/jouer.php?id=<?= e($quiz['id_quiz']) ?>">Copier le lien</button>
                    <a href="quiz/resultats.php?id=<?= e($quiz['id_quiz']) ?>" class="btn">Voir les résultats</a>
                    <a href="quiz/modifier.php?id=<?= e($quiz['id_quiz']) ?>" class="btn">Modifier quiz</a>
                <?php if ($quiz['etat_quiz'] === 'termine'): ?>
                    <h3>Résultats des élèves :</h3>
                    <?php $notes = getNotesEleves($pdo, $quiz['id_quiz']); ?>
                    <ul>
                        <?php foreach ($notes as $eleve): ?>
                            <li>
                                <?= e($eleve['nom'] . ' ' . $eleve['prenom']) ?> :
                                <strong><?= $eleve['note_sur_20'] ?>/20</strong>
                                (<?= $eleve['points_obtenus'] ?>/<?= $eleve['total_points'] ?> pts)
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </section>
</main>