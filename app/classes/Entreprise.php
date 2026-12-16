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
                LEFT JOIN reponse ON question.id_question = reponse.id_question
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
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_quiz' => $id_quiz]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as &$row) {
            $row['pourcentage'] = ($row['total_question'] > 0) 
                ? round(($row['nb_choix'] / $row['total_question']) * 100, 1) 
                : 0;
        }
        return $rows; 
    }
}