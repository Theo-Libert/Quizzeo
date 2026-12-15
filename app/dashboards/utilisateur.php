<?php
$utilisateurObjet = new Utilisateur($pdo);
$mesParticipant = $utilisateurObjet->getQuizRepondus($_SESSION['$id_utilisateur']);
?>
<main>
    <div class="dashboard-header">
        <h1>Mon tableau de bord</h1>
        <a href="compte/profil.php" class="btn">Mon profil</a>
    </div>
    <section class="historique">
        <h2>Quizz dejà repondu</h2>
        <table>
            <thead>
                <tr>
                    <th>Titre Quizz</th>
                    <th>Date réponse</th>
                    <th>Note</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Évaluation PHP & SQL</td>
                    <td>15/12/2026</td>
                    <td>16/20</td>
                </tr>
            </tbody>
        </table>
    </section>
</main>
