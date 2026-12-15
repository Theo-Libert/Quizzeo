# Base de données

À mettre à jour quand le modèle change dans Looping (`dbMerise.loo`, `dbMerise.lo1`).

## Utilisateur

Un utilisateur doit avoir un id, un nom, un prénom (facultatif), un email, un mot de passe, un statut (activé ou désactivé), un rôle.
Date de création du compte, date de dernière activité

## Quiz

Un Quiz doit avoir un titre, une catégorie (facultative), un statut (activé / désactivé), un id, un état d'avancement (en cours d'écriture / lancé / terminé)

Le nombre de réponses et le nombres de questions sont calculés dynamiquement en fonction des relations
Date de création du quiz

### Question

Une question a un titre, un index (numéro de question), un nombre de points et est reliée a un quizz

### Réponse

Une reponse a un titre, si c'est la bonne réponse ou pas (un boléen), un index (question a b c), un type (QCM ou libre) et est relié a une question

### Répondre

Un utilisateur répond en choisissant une réponse (date de la réponse) ou, pour une réponse libre, en écrivant un texte

L'administrateur doit pouvoir gérer les comptes créés et les quizs
Une école peut voir ceux qui ont répondus, et les notes de ceux qui ont répondu à ses quizs
Une entreprises peux voir ceux qui ont répondus et les statistiques de ses quizs
Un utilisateur lambda peut répondre à un quiz

## Règles

- Connexion obligatoire pour tout le site
- Inscription : nom, email, mot de passe + confirmation, rôle (utilisateur / école / entreprise)
- Email déjà existant : erreur « compte déjà créé »
- Mot de passe stocké haché ; à la connexion, on compare les hashs
- Un seul compte admin, déjà en base
- Compte et quiz : actifs ou désactivés par l'admin
- Quiz : état en cours d'écriture, lancé ou terminé

## Tables

### utilisateur

- id_utilisateur (texte, clé)
- nom
- prenom (peut être vide)
- mail (unique)
- mdp (haché, 255)
- role
- compte_actif
- date_creation_utilisateur
- last_activity

### quiz

- id_quiz (texte non devinable, clé)
- titre_quiz (255)
- categorie (facultative)
- quiz_actif
- etat_quiz
- date_creation_quiz
- id_utilisateur (créateur)

### question

- id_question (auto)
- titre_question (255)
- index_question
- points (entier, le PHP met 1 si non précisé)
- id_quiz

### reponse

- id_reponse (auto)
- index_reponse
- titre_reponse (255)
- bonne_reponse
- type_reponse
- id_question

### repondre

- id_utilisateur et id_reponse (clé sur les deux)
- date_reponse
- reponse_libre (1500, seulement pour une réponse libre)

Valeurs : `role` = admin, ecole, entreprise, user ; `etat_quiz` = en_ecriture, lance, termine ; `type_reponse` = 0 (QCM), 1 (libre).

Calculés, pas stockés : nombre de questions et de réponses d'un quiz, note d'un utilisateur (à partir des points des questions, voir « À trancher »), pourcentage par réponse.

## À fournir par le PHP à chaque création (pas de valeur par défaut en base)

- utilisateur : compte_actif (actif au départ), date_creation_utilisateur, last_activity
- quiz : quiz_actif, etat_quiz (en_ecriture au départ), date_creation_quiz
- question : points (1 pour l'entreprise)
- reponse : type_reponse
- repondre : date_reponse

## Choix faits

- Pas de table séparée par rôle (admin, école, entreprise, user) : le rôle est une colonne de `utilisateur`
- Pas de nom d'école / d'entreprise pour l'instant
- Réponse libre (entreprise) : prévue dans la base, côté PHP en bonus. Le texte tapé va dans `repondre.reponse_libre`, jamais dans `reponse`
- Plusieurs réponses cochables par question : volontaire
- Identifiants non devinables pour que personne ne trouve un quiz en essayant des numéros : `uniqid()` en PHP pour le quiz ; utilisateur en texte aussi (profil visible)

## À trancher

- Note d'une question à plusieurs bonnes réponses
- Une même question peut-elle mélanger QCM et réponse libre ?
- Question libre : valeurs de la ligne de support dans `reponse` (`titre_reponse`, `index_reponse`, `bonne_reponse`)
- `schema.sql` : ajouter `CREATE DATABASE` et `DROP TABLE IF EXISTS` ?
