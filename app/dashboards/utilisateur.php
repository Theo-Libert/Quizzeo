<?php
$mesParticipant = getQuizRepondus($pdo, $_SESSION['utilisateur']['id']);
?>

<main>
    <div class="dashboard-header">
        <h1>Mon tableau de bord</h1>
        <a href="compte/profil.php" class="btn">Mon profil</a>
    </div>
    <section class="historique">
        <h2>Quiz déjà répondus</h2>
        <?php if (empty($mesParticipant)): ?>
            <p>Vous n'avez répondu à aucun questionnaire pour l'instant...</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Titre Quiz</th>
                        <th>Date réponse</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mesParticipant as $quiz): ?>
                        <tr>
                            <td><?= e($quiz['titre_quiz']) ?></td>
                            <td><?= e($quiz['date_participation']) ?></td>
                            <td><?= e(libelleEtat($quiz['etat_quiz'])) ?></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
</main>