<?php

function ValiderQuiz($quiz): array
{
    $erreur = [];

    if ($quiz === null) {
        $erreur['quiz'] = 'Ce quiz n\'existe pas.';
        return $erreur;
    }

    if ($quiz->getEtat() === 'en_ecriture') {
        $erreur['quiz'] = 'Ce quiz est encore en cours d\'écriture.';
    } elseif ($quiz->getEtat() === 'termine') {
        $erreur['quiz'] = 'Ce quiz est terminé, vous ne pouvez plus y répondre.';
    } elseif ($quiz->getEtat() !== 'lance') {
        $erreur['quiz'] = 'L\'état de ce quiz n\'a pas pu être déterminé.';
    }
    if (!$quiz->estActif()) {
        $erreur['quiz'] = 'Ce quiz est désactivé.';
    }

    return $erreur;
}

function getReponses(PDO $pdo, int $id_question): array
{
    $stmt = $pdo->prepare(
        'SELECT id_reponse, titre_reponse, type_reponse
         FROM reponse
         WHERE id_question = :id_question
         ORDER BY index_reponse'
    );
    $stmt->execute(['id_question' => $id_question]);

    return $stmt->fetchAll();
}

function getQuestionsRepondues(PDO $pdo, string $id_utilisateur, string $id_quiz): array
{
    $stmt = $pdo->prepare(
        'SELECT DISTINCT question.id_question
         FROM repondre
         JOIN reponse ON repondre.id_reponse = reponse.id_reponse
         JOIN question ON reponse.id_question = question.id_question
         WHERE repondre.id_utilisateur = :id_utilisateur
         AND question.id_quiz = :id_quiz'
    );
    $stmt->execute(['id_utilisateur' => $id_utilisateur, 'id_quiz' => $id_quiz]);
    $lignes = $stmt->fetchAll();

    $ids = [];
    foreach ($lignes as $ligne) {
        $ids[] = (int) $ligne['id_question'];
    }

    return $ids;
}

function enregistrerReponse(PDO $pdo, string $id_utilisateur, int $id_reponse, ?string $reponse_libre): void
{
    $stmt = $pdo->prepare(
        'INSERT INTO repondre (id_utilisateur, id_reponse, date_reponse, reponse_libre)
         VALUES (:id_utilisateur, :id_reponse, NOW(), :reponse_libre)'
    );
    $stmt->execute([
        'id_utilisateur' => $id_utilisateur,
        'id_reponse' => $id_reponse,
        'reponse_libre' => $reponse_libre,
    ]);
}
