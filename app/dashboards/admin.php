<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['id'])){
    if ($_POST['action'] === 'user') {
        toggleStatutUtilisateur($pdo, $_POST['id']);
    } elseif ($_POST['action'] === 'quiz') {
        toggleStatutQuiz($pdo, $_POST['id']);
    }
    echo '<script>window.location.href = "dashboard.php";</script>'; 
    exit;
}
$listeUtilisateurs = getAllUtilisateurs($pdo);
$listeQuiz = getAllQuiz($pdo);
?>
<main>
    <div class="dashboard-header">
        <h1>Espace Admin |Q-U\I/Z\Z/E-O| Contrôle</h1>
    </div>

    <section class="historique">
        <h2>Liste des utilisateurs</h2>
        <?php if (empty($listeUtilisateurs)): ?>
            <p>Aucun utilisateur inscrit pour l'instant...</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Mail</th>
                        <th>Rôle</th>
                        <th>État</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($listeUtilisateurs as $user): ?>
                        <tr>
                            <td><?= e($user['nom']) ?></td>
                            <td><?= e($user['prenom'] ?? '') ?></td>
                            <td><?= e($user['mail']) ?></td>
                            <td><?= e($user['role']) ?></td>
                            <td><?= $user['compte_actif'] ? 'Actif' : 'Désactivé' ?></td>
                            <td>
                                <?php if ($user['role'] !== 'admin'): ?>
                                    <form method="POST">
                                        <input type="hidden" name="action" value="user">
                                        <input type="hidden" name="id" value="<?= e($user['id_utilisateur']) ?>">
                                        <input type="submit" class="btn" value="<?= $user['compte_actif'] ? 'Désactiver' : 'Activer' ?>">
                                    </form>

                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <section class="historique">
        <h2>Liste des quiz</h2>
        <?php if (empty($listeQuiz)): ?>
            <p>Aucun quiz créé pour l'instant...</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Titre Quizz</th>
                        <th>Statut</th>
                        <th>État</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($listeQuiz as $quiz): ?>
                        <tr>
                            <td><?= e($quiz['titre_quiz']) ?></td>
                            <td><?= e($quiz['etat_quiz']) ?></td>
                            <td><?= $quiz['quiz_actif'] ? 'Actif' : 'Désactivé' ?></td>
                            <td>
                                <form method="POST">
                                    <input type="hidden" name="action" value="quiz">
                                    <input type="hidden" name="id" value="<?= e($quiz['id_quiz']) ?>">
                                    <input type="submit" class="btn" value="<?= e($quiz['quiz_actif']) ? 'Désactiver' : 'Activer' ?>">
                                </form>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
</main>
