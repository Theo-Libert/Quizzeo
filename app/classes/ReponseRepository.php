<?php

class ReponseRepository
{
    public const TYPE_CHOIX = 1;  // case à cocher
    public const TYPE_LIBRE = 2;  // réponse libre

    public function __construct(private PDO $pdo) {}

    /** Retourne les réponses indexées par leur index (1 à 8). */
    public function listerParQuestion(int $idQuestion): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT index_reponse, titre_reponse, bonne_reponse, type_reponse
             FROM reponse WHERE id_question = :id ORDER BY index_reponse'
        );
        $stmt->execute(['id' => $idQuestion]);
        $res = [];
        foreach ($stmt->fetchAll() as $l) {
            $res[(int) $l['index_reponse']] = $l;
        }
        return $res;
    }

    /** Remplace toutes les réponses de la question par celles données. */
    public function remplacer(int $idQuestion, array $reponses): void
    {
        $this->pdo->beginTransaction();
        try {
            $del = $this->pdo->prepare('DELETE FROM reponse WHERE id_question = :id');
            $del->execute(['id' => $idQuestion]);

            $ins = $this->pdo->prepare(
                'INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
                 VALUES (:idx, :titre, :bonne, :type, :id)'
            );
            foreach ($reponses as $r) {
                $ins->execute([
                    'idx'   => $r['index'],
                    'titre' => $r['titre'],
                    'bonne' => $r['bonne'] ? 1 : 0,
                    'type'  => $r['type'],
                    'id'    => $idQuestion,
                ]);
            }
            $this->pdo->commit();
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
