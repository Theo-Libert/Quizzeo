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

    public function trouver(int $idQuestion): ?Question
    {
        $stmt = $this->pdo->prepare(
            'SELECT id_question, titre_question, index_question, points, id_quiz
             FROM question WHERE id_question = :id'
        );
        $stmt->execute(['id' => $idQuestion]);
        $ligne = $stmt->fetch();
        if ($ligne === false) {
            return null;
        }
        return new Question((int) $ligne['id_question'], $ligne['titre_question'],
            (int) $ligne['index_question'], (int) $ligne['points'], $ligne['id_quiz']);
    }
    // beginTransaction -> en cas d'erreur ça annule les modifications, sinon on peut faire la méthode en comm sous la fonction, mais y'a pas de rollback -> peut créer des problèmes
    public function supprimer(int $idQuestion, string $idQuiz): void
{
    $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare(
                'SELECT index_question FROM question
                WHERE id_question = :id AND id_quiz = :id_quiz'
            );
            $stmt->execute(['id' => $idQuestion, 'id_quiz' => $idQuiz]);
            $index = $stmt->fetchColumn();

            if ($index === false) {
                $this->pdo->rollBack();
                return;
            }

            $this->pdo->prepare(
                'DELETE FROM repondre WHERE id_reponse IN
                (SELECT id_reponse FROM reponse WHERE id_question = :id)'
            )->execute(['id' => $idQuestion]);

            $this->pdo->prepare('DELETE FROM reponse WHERE id_question = :id')
                    ->execute(['id' => $idQuestion]);

            $this->pdo->prepare('DELETE FROM question WHERE id_question = :id')
                    ->execute(['id' => $idQuestion]);

            $this->pdo->prepare(
                'UPDATE question SET index_question = index_question - 1
                WHERE id_quiz = :id_quiz AND index_question > :idx'
            )->execute(['id_quiz' => $idQuiz, 'idx' => (int) $index]);

            $this->pdo->commit();
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    // public function supprimer(int $idQuestion, string $idQuiz): void
    // {
    //     $stmt = $this->pdo->prepare(
    //         'SELECT index_question FROM question
    //         WHERE id_question = :id AND id_quiz = :id_quiz'
    //     );
    //     $stmt->execute(['id' => $idQuestion, 'id_quiz' => $idQuiz]);
    //     $index = $stmt->fetchColumn();

    //     if ($index === false) {   // question absente ou d'un autre quiz
    //         return;
    //     }

    //     $this->pdo->prepare(
    //         'DELETE FROM repondre WHERE id_reponse IN
    //         (SELECT id_reponse FROM reponse WHERE id_question = :id)'
    //     )->execute(['id' => $idQuestion]);

    //     $this->pdo->prepare('DELETE FROM reponse WHERE id_question = :id')
    //             ->execute(['id' => $idQuestion]);

    //     $this->pdo->prepare('DELETE FROM question WHERE id_question = :id')
    //             ->execute(['id' => $idQuestion]);

    //     $this->pdo->prepare(
    //         'UPDATE question SET index_question = index_question - 1
    //         WHERE id_quiz = :id_quiz AND index_question > :idx'
    //     )->execute(['id_quiz' => $idQuiz, 'idx' => (int) $index]);
    // }
}