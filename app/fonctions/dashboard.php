<?php
// Requêtes SQL des dashboards. Chaque fonction reçoit la connexion $pdo.

// Les quiz d'un utilisateur (école ou entreprise) avec le nombre de réponses
function getMesQuiz(PDO $pdo, string $idUtilisateur): array
{
    $sql = "SELECT q.id_quiz, q.titre_quiz, q.etat_quiz, q.quiz_actif,
                   COUNT(DISTINCT rep.id_utilisateur) AS nb_reponses
            FROM quiz q
            LEFT JOIN question qu ON q.id_quiz = qu.id_quiz
            LEFT JOIN reponse r ON qu.id_question = r.id_question
            LEFT JOIN repondre rep ON r.id_reponse = rep.id_reponse
            WHERE q.id_utilisateur = :id_utilisateur
            GROUP BY q.id_quiz, q.titre_quiz, q.etat_quiz, q.quiz_actif
            ORDER BY q.date_creation_quiz DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id_utilisateur' => $idUtilisateur]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// École : la note sur 20 de chaque élève ayant répondu au quiz
function getNotesEleves(PDO $pdo, string $idQuiz): array
{
    // 1. Chaque question du quiz : ses points et son nombre de bonnes réponses
    $stmt = $pdo->prepare("SELECT question.id_question, question.points, SUM(reponse.bonne_reponse) AS nb_bonnes
                           FROM question
                           INNER JOIN reponse ON reponse.id_question = question.id_question
                           WHERE question.id_quiz = :id_quiz
                           GROUP BY question.id_question, question.points");
    $stmt->execute(['id_quiz' => $idQuiz]);
    $questions = [];
    $totalPoints = 0;
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $question) {
        $questions[$question['id_question']] = $question;
        $totalPoints += $question['points'];
    }

    // 2. Chaque élève, pour chaque question : nombre de cases cochées et de bonnes cases cochées
    $stmt = $pdo->prepare("SELECT utilisateur.id_utilisateur, utilisateur.nom, utilisateur.prenom, reponse.id_question,
                                  COUNT(*) AS nb_cochees, SUM(reponse.bonne_reponse) AS nb_bonnes_cochees
                           FROM repondre
                           INNER JOIN utilisateur ON repondre.id_utilisateur = utilisateur.id_utilisateur
                           INNER JOIN reponse ON repondre.id_reponse = reponse.id_reponse
                           INNER JOIN question ON reponse.id_question = question.id_question
                           WHERE question.id_quiz = :id_quiz
                           GROUP BY utilisateur.id_utilisateur, utilisateur.nom, utilisateur.prenom, reponse.id_question");
    $stmt->execute(['id_quiz' => $idQuiz]);

    // 3. Points de chaque élève : une question rapporte ses points si elle est réussie
    $eleves = [];
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
        $id = $ligne['id_utilisateur'];
        $question = $questions[$ligne['id_question']];
        if (!isset($eleves[$id])) {
            $eleves[$id] = ['nom' => $ligne['nom'], 'prenom' => $ligne['prenom'], 'points_obtenus' => 0];
        }

        $toutesLesBonnes = $ligne['nb_bonnes_cochees'] == $question['nb_bonnes'];
        $aucuneFausse = $ligne['nb_cochees'] == $ligne['nb_bonnes_cochees'];
        if ($toutesLesBonnes && $aucuneFausse) {
            $eleves[$id]['points_obtenus'] += $question['points'];
        }
    }

    // 4. Note sur 20
    foreach ($eleves as $id => $eleve) {
        $eleves[$id]['total_points'] = $totalPoints;
        $eleves[$id]['note_sur_20'] = round($eleve['points_obtenus'] / $totalPoints * 20, 2);
    }
    return $eleves;
}

// Entreprise : les personnes qui ont répondu au quiz
function getParticipants(PDO $pdo, string $idQuiz): array
{
    $sql = "SELECT DISTINCT utilisateur.nom, utilisateur.prenom
            FROM repondre
            INNER JOIN utilisateur ON repondre.id_utilisateur = utilisateur.id_utilisateur
            INNER JOIN reponse ON repondre.id_reponse = reponse.id_reponse
            INNER JOIN question ON reponse.id_question = question.id_question
            WHERE question.id_quiz = :id_quiz";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id_quiz' => $idQuiz]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Entreprise : le pourcentage de choix pour chaque réponse
function getPourcentagesReponses(PDO $pdo, string $idQuiz): array
{
    $sql = "SELECT question.id_question, question.titre_question, r.titre_reponse,
                   COUNT(repondre.id_utilisateur) AS nb_choix,
                   (SELECT COUNT(*) FROM repondre rep1
                    INNER JOIN reponse r2 ON rep1.id_reponse = r2.id_reponse
                    WHERE r2.id_question = question.id_question) AS total_question
            FROM question
            INNER JOIN reponse r ON question.id_question = r.id_question
            LEFT JOIN repondre ON r.id_reponse = repondre.id_reponse
            WHERE question.id_quiz = :id_quiz AND r.type_reponse = 0
            GROUP BY question.id_question, question.titre_question, r.id_reponse, r.titre_reponse";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id_quiz' => $idQuiz]);
    $lignes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($lignes as $i => $ligne) {
        if ($ligne['total_question'] > 0) {
            $lignes[$i]['pourcentage'] = round(($ligne['nb_choix'] / $ligne['total_question']) * 100, 1);
        } else {
            $lignes[$i]['pourcentage'] = 0;
        }
    }
    return $lignes;
}

// Utilisateur : les quiz auxquels il a déjà répondu
function getQuizRepondus(PDO $pdo, string $idUtilisateur): array
{
    $sql = "SELECT DISTINCT q.id_quiz, q.titre_quiz, q.etat_quiz, MAX(rep.date_reponse) AS date_participation
            FROM repondre rep
            INNER JOIN reponse r ON rep.id_reponse = r.id_reponse
            INNER JOIN question qu ON r.id_question = qu.id_question
            INNER JOIN quiz q ON qu.id_quiz = q.id_quiz
            WHERE rep.id_utilisateur = :id_utilisateur
            GROUP BY q.id_quiz, q.titre_quiz, q.etat_quiz
            ORDER BY date_participation DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id_utilisateur' => $idUtilisateur]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
// Admin : récupérer tous les utilisateurs
function getAllUtilisateurs(PDO $pdo): array
{
    $stmt = $pdo->query("SELECT * FROM utilisateur ORDER BY nom ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Admin : récupérer tous les quiz
function getAllQuiz(PDO $pdo): array
{
    $stmt = $pdo->query("SELECT * FROM quiz ORDER BY date_creation_quiz DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Admin : activer / désactiver un utilisateur
function toggleStatutUtilisateur(PDO $pdo, string $idUtilisateur): void
{
    $stmt = $pdo->prepare("UPDATE utilisateur SET compte_actif = NOT compte_actif WHERE id_utilisateur = :id");
    $stmt->execute(['id' => $idUtilisateur]);
}

// Admin : activer / désactiver un quiz
function toggleStatutQuiz(PDO $pdo, string $idQuiz): void
{
    $stmt = $pdo->prepare("UPDATE quiz SET quiz_actif = NOT quiz_actif WHERE id_quiz = :id");
    $stmt->execute(['id' => $idQuiz]);
}
