<?php 
class Utilisateur{
    private $pdo;
    public function __construct($pdo){
        $this->pdo = $pdo;
    }
    public function getQuizRepondus($id_utilisateur){
        $sql = "SELECT DISTINCT q.id_quiz, q.titre_quiz, q.etat_quiz, MAX(rep.date_reponse) AS date_participation FROM repondre rep
        INNER JOIN reponse r ON rep.id_reponse = r.id_reponse
        INNER JOIN question qu ON r.id_question = qu.id_question
        INNER JOIN quiz q ON qu.id_quiz = q.id_quiz
        WHERE rep.id_utilisateur = :id_user
        GROUP BY q.id_quiz, q.titre_quiz, q.etat_quiz
        ORDER BY date_participation DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_user' => $id_utilisateur]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>