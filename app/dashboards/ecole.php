<?php
require_once __DIR__ . '/../classes/Ecole.php';
$ecoleObjet = new Ecole($pdo);
$mesQuiz = $ecoleObjet->getMesQuiz($_SESSION['id_utilisateur']);
?>


<main class="dashboard-container">
    <div class="dashboard-header">
        <h1>Espace École |Q-U\I/Z\Z/E-O| Mes Évaluations</h1>
        <a href="quiz/cree.php" class="btn btn-primary">+ Nouveau Quiz</a>
    </div>

    <section class="quiz-grid">
        <?php foreach ($mesQuiz as $quiz): ?>
            <article class="quiz-card">
                <h2><?= htmlspecialchars($quiz['titre_quiz']) ?></h2>
                <p>Statut : <strong><?= htmlspecialchars($quiz['etat_quiz']) ?></strong></p>
                <p>Nombre réponses : <strong><?= $quiz['nb_reponses'] ?></strong></p>

                <?php if (!$quiz['quiz_actif']): ?>
                    <p class="alerte-rouge">Désactiver par l'administrateur</p>
                <?php endif; ?>

                <button type="button" class="btn-copy" data-lien="quiz/jouer.php?id=<?= $quiz['id_quiz'] ?>">
                    Copier le lien d'accès
                </button>

                <?php if ($quiz['etat_quiz'] === 'termine'): ?>
                    <h3>Resultats des eleves :</h3>
                    <?php $notes = $ecoleObjet->getNotesEleves($quiz['id_quiz']); ?>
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
