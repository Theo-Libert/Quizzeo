<?php
require_once __DIR__ . '/../classes/Utilisateur.php';

$utilisateurObjet = new Utilisateur($pdo);
$mesParticipant = $utilisateurObjet->getQuizRepondus($_SESSION['id_utilisateur']);
?>

<main>
    <div class="dashboard-header">
        <h1>Mon tableau de bord</h1>
        <a href="compte/profil.php" class="btn">Mon profil</a>
    </div>
    <section class="historique">
        <h2>Quizz dejà repondu</h2>
        <?php if (empty($mesParticipant)): ?>
            <p>Vous n'avez repondu a aucun questionnaire pour l'instant...</p>
            <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Titre Quizz</th>
                    <th>Date réponse</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mesParticipant as $quiz): ?>
                <tr>
                    <td><?= htmlspecialchars($quiz['titre_quiz']) ?></td>
                    <td><?= htmlspecialchars($quiz['date_participation']) ?></td>
                    <td><?= htmlspecialchars($quiz['etat_quiz']) ?></td>
                </tr>
                <?php endforeach ?>
            </tbody>
        </table>
        <?php endif; ?>
    </section>
</main>
