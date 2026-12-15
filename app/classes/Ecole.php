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
    public function getNote($id_quiz){
        $sqlTotal = "SELECT SUM(points) AS total_points FROM question WHERE id_quiz = :id_quiz";
        $stmtTotal = $this->pdo->prepare($sqlTotal);
        $stmtTotal->execute(['id_quiz' => $id_quiz]);
        $totalPoints = $stmtTotal->fetchColumn() ? : 1;
    }
}
?>