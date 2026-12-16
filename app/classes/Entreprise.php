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
    
    public function getParticipants($id_quiz) {
        $sql = "SELECT DISTINCT utilisateur.nom, utilisateur.prenom
        FROM repondre
        INNER JOIN utilisateur ON repondre.id_utilisateur = utilisateur.id_utilisateur
        INNER JOIN reponse ON repondre.id_reponse = reponse.id_reponse
        INNER JOIN question ON reponse.id_question = question.id_question
        WHERE question.id_quiz = :id_quiz";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_quiz' => $id_quiz]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getPourcentagesReponses($id_quiz) {
        
    }
}