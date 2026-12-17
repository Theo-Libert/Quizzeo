## Lundi 14 Décembre :

- Ajout du taskboard qui a servi de base pour le suivi
- Modélisation de la database avec Merise :
    - Création du fichier de suivi pour avoir une idée de ce dont chaque objet à besoin + des relations
    - Modélisation dans looping
- Ajout de l'idée des catégories sur le fichier de suivi qui a eu sa propre branche dédiée pour pouvoir mettre à jour la répartition des taches
- Ajout des pages register et login : début de mise en place des fonctions qui y sont liées

## Mardi 15 Décembre

- Mise en place des fonctions login et register :
  - Vérification du nom : non vide et inférieur à 255 caractères
  - Vérification du mail : non vide, pas déjà dans la base de donnée pour register
  - Vérification et confirmation du mot de passe : minimum 8 caractères
  - Hashage du mot de passe
  - Si prénom ajouté : max 255 caractères
  - Vérification du role
  - Vérification du mail et du mot de passe dans login
- Ajout du captcha : simplifié pour ne pas se compliquer la tache avec un captcha externe
- Ajout d'une proposition creer un compte/se connecter sur les pages login et register
- Création des classes pour enregistrer les utilisateurs

## Mercredi 16 Décembre

- Suppression de fonctions inutiles dans Ecole et Entreprise
- Suppression de la fonction pour créer un objet utilisateur dans la classe utilisateur
- Ajout de la création de quiz :
  - 3 fichiers créés pour créer un code plus simple, plus lisible, et avoir un visuel plus clean
  - Ajout des classes Quiz et Questions pour gérer leur connection avec la base de données
  - Ajout des repository pour ces deux classes ainsi que celui pour les réponses afin de gérer toutes les fonctions qui leurs sont liées
  - Mise en place de la visualisation des quizs(leurs questions) puis de la visualisation des réponses au questions -> Visuel plus simple pour l'utilisateur plutot que tout avoir sur la même page
  - Ajout d'un bouton de suppression des questions
  - Ajout d'un système de validation des réponses au questions : 
    - Si la réponse libre est vide -> acceptée
    - Une seule réponse libre autorisée par question
    - Pas de doublons de titre
    - Vérification du nombre de réponses sélectionnées : Si une seule réponse libre -> accepté / sinon refusé
    - Si l'utilisateur est une école -> les questions sont automatiquement des cases à cocher
    - Si l'utilisateur est une entreprise -> pas de gestion de points par question

## Jeudi 17 Décembre

- Gestion de l'état du quiz de manière linéaire :
  - Quiz créé -> état en cours -> modification possible
  - Lancé -> modification impossible
  - Terminé -> modification et réponse impossible
  - Confirmation avant un changement d'état
  - Si aucune question/réponses au questions/réponses insuffisantes aux questions -> changement vers lancé refusé
- Prénom obligatoire si un utilisateur simple est sélectionné