<?php

class QuizRepository
{
    public function __construct(private PDO $pdo) {}

    public function creer(string $titre, string $idUtilisateur): string
    {
        $idQuiz = uniqid('q_', true);

        $stmt = $this->pdo->prepare(
            'INSERT INTO quiz (id_quiz, titre_quiz, quiz_actif, etat_quiz, date_creation_quiz, id_utilisateur)
             VALUES (:id_quiz, :titre_quiz, 1, \'en_ecriture\', NOW(), :id_utilisateur)'
        );
        $stmt->execute([
            'id_quiz'        => $idQuiz,
            'titre_quiz'     => $titre,
            'id_utilisateur' => $idUtilisateur,
        ]);

        return $idQuiz;
    }

    public function trouver(string $idQuiz): ?Quiz
    {
        $stmt = $this->pdo->prepare('SELECT * FROM quiz WHERE id_quiz = :id_quiz');
        $stmt->execute(['id_quiz' => $idQuiz]);
        $ligne = $stmt->fetch();

        if ($ligne === false) {
            return null;
        }

        return new Quiz(
            $ligne['id_quiz'],
            $ligne['titre_quiz'],
            $ligne['categorie'],
            (bool) $ligne['quiz_actif'],
            $ligne['etat_quiz'],
            $ligne['id_utilisateur'],
        );
    }

    private const ETAT_SUIVANT = [
        'en_ecriture' => 'lance',
        'lance'       => 'termine',
    ];

    public function passerEtatSuivant(Quiz $quiz): bool{
        $etatSuivant = self::ETAT_SUIVANT[$quiz->getEtat()] ?? null;
        if ($etatSuivant === null) {
            return false;
        }

        $stmt = $this->pdo->prepare(
            'UPDATE quiz SET etat_quiz = :etat_suivant
            WHERE id_quiz = :id_quiz AND etat_quiz = :etat_actuel'
        );
        $stmt->execute([
            'etat_suivant' => $etatSuivant,
            'id_quiz'      => $quiz->getId(),
            'etat_actuel'  => $quiz->getEtat(),
        ]);

        return $stmt->rowCount() === 1;
    }

    public function listerSansReponse(string $idQuiz): array
    {
        $stmt = $this->pdo->prepare('SELECT question.index_questionFROM questionWHERE question.id_quiz = :id_quiz
        AND NOT EXISTS (SELECT 1 FROM reponseWHERE reponse.id_question = question.id_question)
            ORDER BY question.index_question'
        );
        $stmt->execute(['id_quiz' => $idQuiz]);

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}