<?php
require_once __DIR__ . '/commun.php';
$utilisateur = $_SESSION['utilisateur'] ?? null;

if($utilisateur === null) {
    header('Location: ../index.php');
    exit;
}

if($utilisateur['role'] !== 'ecole' && $utilisateur['role'] !== 'entreprise') {
    header('Location: ../index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $erreur = [];
    $questionsValides = [];
    $titreQuiz = trim($_POST['titre_quiz'] ?? '');
    if(mb_strlen($titreQuiz) === 0 || mb_strlen($titreQuiz) > 255) {
        $erreur['titre_quiz'] = 'Le titre du quiz doit être compris entre 1 et 255 caractères.';
    }
    $questions = $_POST['questions'] ?? [];
    if(empty($questions)) {
        $erreur['questions'] = 'Au moins une question doit être saisie.';
    }

    foreach ($questions as $i => $question) {
        $titreQuestion = trim($question['titre'] ?? '');
        $type          = $question['type'] ?? '';
        $points        = $question['points'] ?? '';

        // TODO : titre de question non vide
        if(mb_strlen($titreQuestion) === 0 || mb_strlen($titreQuestion) > 255) {
            $erreur['titre_question'] = 'La question doit être comprise entre 1 et 255 caractères.';
        }
        // TODO : $type doit être '0' ou '1'
        if($type !== '0' && $type !== '1') {
            $erreur['questions'][$i] = 'Le type de la question doit être 0 ou 1.';
            }
        // TODO : si l'utilisateur est une entreprise, forcer $points à 1
        if($utilisateur['role'] === 'entreprise') {
            $points = 1;
        }
        // TODO : $points doit être un entier >= 1
        //        (indice : filter_var avec FILTER_VALIDATE_INT)
        if(filter_var($points, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false){
            $erreur['points'][$i] = 'Le nombre de points de la question doit être un entier supérieur à 0.';
        }
        $reponsesValides = [];
        $nbBonnes = 0;

         if ($type === '0') {
            $reponses = $question['reponses'] ?? [];
            if (!is_array($reponses)) {
                $reponses = [];
            }

            foreach ($reponses as $reponse) {
                $questionOk = true;
                $texte = trim($reponse['texte'] ?? '');

                if (mb_strlen($texte) === 0) {
                    continue;
                }

                if (mb_strlen($texte) > 255) {
                    $erreur['reponses'][$i] = 'Une réponse ne peut pas dépasser 255 caractères.';
                    $questionOk = false;
                    continue;
                }

                $bonne = isset($reponse['bonne']);
                if ($bonne) {
                    $nbBonnes++;
                }

                $reponsesValides[] = [
                    'texte' => $texte,
                    'bonne' => $bonne,
                ];
            }

            $nbReponses = count($reponsesValides);
            if ($nbReponses < 2 || $nbReponses > 8) {
                $erreur['reponses'][$i] = 'Une question doit avoir entre 2 et 8 réponses.';
                $questionOk = false;
            }

            if ($nbBonnes < 1) {
                $erreur['bonnes'][$i] = 'Au moins une réponse doit être cochée comme bonne.';
                $questionOk = false;
            }
        }
        if ($questionOk) {
            $questionsValides[] = [
                'titre'    => $titreQuestion,
                'type'     => (int) $type,
                'points'   => (int) $points,
                'reponses' => $reponsesValides,
            ];
        }
    }

    // Pour tester : à supprimer ensuite
    var_dump($erreur, $questionsValides);

    if (count($erreur) === 0) {
        // étape 4 : transaction + INSERT (avec $titreQuiz et $questionsValides)
    }

    // étape 5 : erreurs + anciennes valeurs en session, redirection
}
