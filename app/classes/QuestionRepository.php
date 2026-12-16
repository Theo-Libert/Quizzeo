<?php

class QuestionRepository
{
    public function __construct(private PDO $pdo) {}

    public function listerParQuiz(string $idQuiz): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id_question, titre_question, index_question, points, id_quiz
             FROM question
             WHERE id_quiz = :id_quiz
             ORDER BY index_question'
        );
        $stmt->execute(['id_quiz' => $idQuiz]);

        $questions = [];
        foreach ($stmt->fetchAll() as $ligne) {
            $questions[] = new Question(
                (int) $ligne['id_question'],
                $ligne['titre_question'],
                (int) $ligne['index_question'],
                (int) $ligne['points'],
                $ligne['id_quiz'],
            );
        }
        return $questions;
    }

    public function compter(string $idQuiz): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM question WHERE id_quiz = :id_quiz');
        $stmt->execute(['id_quiz' => $idQuiz]);
        return (int) $stmt->fetchColumn();
    }

    public function ajouter(string $idQuiz, string $titre, int $points): void
    {
        $index = $this->compter($idQuiz) + 1;

        $stmt = $this->pdo->prepare(
            'INSERT INTO question (titre_question, index_question, points, id_quiz)
             VALUES (:titre_question, :index_question, :points, :id_quiz)'
        );
        $stmt->execute([
            'titre_question' => $titre,
            'index_question' => $index,
            'points'         => $points,
            'id_quiz'        => $idQuiz,
        ]);
    }
}