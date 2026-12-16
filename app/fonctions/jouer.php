<?php

function ValiderQuiz($quiz): array
{
    $erreur = [];

    if ($quiz === false) {
        $erreur['quiz'] = 'Ce quiz n\'existe pas.';
        return $erreur;
    }

    if ($quiz['etat_quiz'] === 'en_ecriture') {
        $erreur['quiz'] = 'Ce quiz est encore en cours d\'écriture.';
    } elseif ($quiz['etat_quiz'] === 'termine') {
        $erreur['quiz'] = 'Ce quiz est terminé, vous ne pouvez plus y répondre.';
    } elseif ($quiz['etat_quiz'] !== 'lance') {
        $erreur['quiz'] = 'L\'état de ce quiz n\'a pas pu être déterminé.';
    }
    if (!$quiz['quiz_actif']) {
        $erreur['quiz'] = 'Ce quiz est désactivé.';
    }

    return $erreur;
}