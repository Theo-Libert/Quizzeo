<?php
class Entreprise {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    public function getMesQuiz($id_entreprise) {
        $sql = "SELECT quiz.id_quiz, quiz.titre_quiz, quiz.etat_quiz, quiz.quiz_actif,
                       COUNT(DISTINCT rep.id_utilisateur) AS nb_reponses
                FROM quiz 
                LEFT JOIN question ON quiz.id_quiz = question.id_quiz
                LEFT JOIN reponse ON qu.id_question = reponse.id_question
                LEFT JOIN repondre rep ON reponse.id_reponse = rep.id_reponse
                WHERE quiz.id_utilisateur = :id_entreprise
                GROUP BY quiz.id_quiz, quiz.titre_quiz, quiz.etat_quiz, quiz.quiz_actif
                ORDER BY quiz.date_creation_quiz DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_entreprise' => $id_entreprise]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}