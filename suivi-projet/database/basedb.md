# Base pour merise

## Utilisateur

Un utilisateur doit avoir un un id, nom, un email, un mot de passe, un statut (activé ou désactivé), un rôle.
Date de création du compte

## Quiz

Un Quiz doit avoir un nom de quiz, un statut (activé / désactivé), un id, un état d'avancement (en cours d'écriture / lancé / terminé)

Le nombre de réponses et le nombres de questions sont calculés dynamiquement en fonction des relations
Date de création du quiz

### Question

Une question a un titre et un index (numéro de question) et est reliée a un quizz

### Réponse

Une reponse a un contenu, si c'est la bonne réponse ou pas (un boléen) , un index (question a b c) et est relié a une question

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
