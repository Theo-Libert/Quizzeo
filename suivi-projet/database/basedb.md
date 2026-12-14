# Base pour merise

Dans l'utilisateur doit avoir un nom, un email, un mot de passe, un id, un statut, un rôle.
Dans Quiz doit avoir un nom de quiz, un statut, un nombre de questions, un nombre de reponses, un id, un état d'avancement
L'administrateur doit pouvoir gérer les comptes créés et les quizs
Une école peut voir ceux qui ont répondus, et les notes de ceux qui ont répondu à ses quizs
Une entreprises peux voir ceux qui ont répondus et les statistiques de ses quizs
Un utilisateur lambda peut répondre à un quiz

## Utilisateur

- nom_utilisateur
- role
- mail
- mdp
- statut_compte
- id_utilisateur (clé)

## Quiz

- nom_quiz
- statut_quiz
- id_quiz (clé)
- nb_questions
- nb réponses
- catégorie

## Admin

id_utilisateur

## Ecole

- id_utilisateur
- nom_ecole

## Entreprise

- nom_entreprise
- id_utilisateur

## user

- id utilisateur