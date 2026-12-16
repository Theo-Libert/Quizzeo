<?php
$base = '../';
require_once __DIR__ . '/../../app/fonctions/commun.php';
require_once __DIR__ . '/../../app/fonctions/dashboard.php';

if (!isset($_SESSION['utilisateur']) || !isset($_GET['id'])) {
    header('Location: ../dashboard.php');
    exit;
}

$pdo = Database::getConnexion();
$idQuiz = $_GET['id'];
$role = $_SESSION['utilisateur']['role'];

// Récupération du titre du quiz
$stmt = $pdo->prepare("SELECT titre_quiz, etat_quiz FROM quiz WHERE id_quiz = :id");
$stmt->execute(['id' => $idQuiz]);
$quiz = $stmt->fetch(PDO::FETCH_ASSOC);

require_once __DIR__ . '/../../app/templates/header.php';
?>

<main>
    <div class="dashboard-header">
        <h1>Résultats : <?= e($quiz['titre_quiz'] ?? 'Quiz') ?></h1>
        <a href="../dashboard.php" class="btn">Retour au tableau de bord</a>
    </div>

    <?php if ($role === 'ecole'): ?>
        <section class="historique">
            <h2>Notes des élèves</h2>
            <?php $notes = getNotesEleves($pdo, $idQuiz); ?>
            <?php if (empty($notes)): ?>
                <p>Aucun élève n'a encore répondu à ce quiz...</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Points</th>
                            <th>Note / 20</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($notes as $eleve): ?>
                            <tr>
                                <td><?= e($eleve['nom']) ?></td>
                                <td><?= e($eleve['prenom']) ?></td>
                                <td><?= $eleve['points_obtenus'] ?> / <?= $eleve['total_points'] ?></td>
                                <td><strong><?= $eleve['note_sur_20'] ?> / 20</strong></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>

    <?php elseif ($role === 'entreprise'): ?>
        <section class="historique">
            <h2>Liste des participants</h2>
            <?php $participants = getParticipants($pdo, $idQuiz); ?>
            <?php if (empty($participants)): ?>
                <p>Aucun participant pour l'instant...</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Prénom</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($participants as $p): ?>
                            <tr>
                                <td><?= e($p['nom']) ?></td>
                                <td><?= e($p['prenom']) ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>

        <section class="historique">
            <h2>Statistiques des réponses (QCM)</h2>
            <?php $stats = getPourcentagesReponses($pdo, $idQuiz); ?>
            <?php if (empty($stats)): ?>
                <p>Aucune statistique disponible...</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Question</th>
                            <th>Réponse</th>
                            <th>Pourcentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stats as $s): ?>
                            <tr>
                                <td><?= e($s['titre_question']) ?></td>
                                <td><?= e($s['titre_reponse']) ?></td>
                                <td><strong><?= $s['pourcentage'] ?> %</strong></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/../../app/templates/footer.php'; ?>
