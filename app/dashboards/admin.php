<?php
$mesQuiz = getMesQuiz($pdo, $_SESSION['utilisateur']['id']);
?>


<main class="dashboard-container">
    <div class="dashboard-header">
        <h1>Espace Admin |Q-U\I/Z\Z/E-O| Contrôle</h1>
    </div>

    <section class="quiz-grid">
        <?php foreach ($mesQuiz as $quiz): ?>
            <article class="quiz-card">
                <h2><?= htmlspecialchars($quiz['titre_quiz']) ?></h2>
                <p>Statut : <strong><?= htmlspecialchars($quiz['etat_utilisateur']) ?></strong></p>
                <p>Nombre réponses : <strong><?= $quiz['nb_reponses'] ?></strong></p>

                <?php if (!$quiz['quiz_actif']): ?>
                    <p class="alerte-rouge">QUizz non actif</p>
                <?php endif; ?>
                <?php if ($quiz['etat_quiz'] === 'termine'): ?>
                    <h3>Resultats des eleves :</h3>
                    <?php $notes = getNotesEleves($pdo, $quiz['id_quiz']); ?>
                    <ul>
                        <?php foreach ($notes as $eleve): ?>
                            <li>
                                <?= htmlspecialchars($eleve['nom'] . ' ' . $eleve['prenom']) ?> : 
                                <strong><?= $eleve['note_sur_20'] ?>/20</strong> (<?= $eleve['points_obtenus'] ?>/<?= $eleve['total_points'] ?> pts)
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </section>
</main>
