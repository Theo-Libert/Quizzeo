<?php
class Ecole {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getMesQuiz($id_ecole) {
        $sql = "SELECT q.id_quiz, q.titre_quiz, q.etat_quiz, q.quiz_actif,
                       COUNT(DISTINCT rep.id_utilisateur) AS nb_reponses
                FROM quiz q
                LEFT JOIN question qu ON q.id_quiz = qu.id_quiz
                LEFT JOIN reponse r ON qu.id_question = r.id_question
                LEFT JOIN repondre rep ON r.id_reponse = rep.id_reponse
                WHERE q.id_utilisateur = :id_ecole
                GROUP BY q.id_quiz, q.titre_quiz, q.etat_quiz, q.quiz_actif
                ORDER BY q.date_creation_quiz DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_ecole' => $id_ecole]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getNotesEleves($id_quiz){
        $sqlTotal = "SELECT SUM(points) AS total_points FROM question WHERE id_quiz = :id_quiz";
        $stmtTotal = $this->pdo->prepare($sqlTotal);
        $stmtTotal->execute(['id_quiz' => $id_quiz]);
        $totalPoints = $stmtTotal->fetchColumn() ? : 1;
        $sqlNotes = "SELECT utilisateur.nom, utilisateur.prenom, SUM(CASE WHEN reponse.bonne_reponse = 1 THEN question.points ELSE 0 END) AS points_obtenus FROM repondre rep 
        INNER JOIN utilisateur ON rep.id_utilisateur = utilisateur.id_utilisateur
        INNER JOIN reponse ON rep.id_reponse = reponse.id_reponse
        INNER JOIN question ON reponse.id_question = question.id_question
        WHERE question.id_quiz = :id_quiz
        GROUP BY utilisateur.id_utilisateur, utilisateur.nom, utilisateur.prenom";


        $stmtNotes = $this->pdo->prepare($sqlNotes);
        $stmtNotes->execute(['id_quiz' => $id_quiz]);
        $eleves = $stmtNotes->fetchAll(PDO::FETCH_ASSOC);

        foreach ($eleves as &$eleve) {
            $eleve['note_sur_20'] = round(($eleve['points_obtenus'] / $totalPoints) * 20, 2);
            $eleve['total_points'] = $totalPoints;
        }
        return $eleves;

    }
}
?>