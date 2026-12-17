## Lundi 14 Décembre

- Création du dépôt GitHub avec les trois membres, ajout du PDF de consignes
- Push direct sur `main` bloqué : travail par branches et Pull Requests relues
- Fichiers de répartition des tâches et d'organisation des pages
- Premiers `header.php`, `footer.php` et `index.php`
- Note sur les identifiants uniques (id de quiz non devinable, pour le partage par lien)
- Revue du schéma Merise avec Hugo, modifications dans Looping :
  - Mot de passe en 255 caractères (un hash prend de la place)
  - `compte_actif` et `quiz_actif` pour l'activation par l'admin
  - `etat_quiz` sur 3 valeurs : en cours d'écriture, lancé, terminé
  - Points par question, prénom de l'utilisateur, `id_reponse` en compteur

## Mardi 15 Décembre

- Fichiers de suivi : `SUIVI.md`, `basedb.md` (décisions sur la base), `pages.md` (pages et formulaires)
- Captures du schéma (E/A et MLD) et script `schema.sql`
- Réorganisation du dépôt : `public/` pour les pages accessibles, `app/` pour le reste (classes, fonctions, SQL)
- Jeu de données de test : un compte par rôle, des quiz dans chaque état, des réponses
- Fonctions rangées dans `app/fonctions/`

## Mercredi 16 Décembre

- Requêtes des dashboards (écrites par Aurélien dans les classes) déplacées dans `app/fonctions/dashboard.php`
- Dashboards adaptés à la session de connexion
- Utilisation de la fonction `e()` à la place de `htmlspecialchars` partout
- Déconnexion : `logout.php` et bouton dans le header
- Connexion obligatoire centralisée dans `commun.php` : les pages n'ont plus à vérifier elles-mêmes
- Début de `jouer.php` :
  - Vérification de l'état du quiz (non lancé, terminé, désactivé)
  - Affichage d'une question et de ses réponses

## Jeudi 17 Décembre

- Fin de `jouer.php` :
  - Une question à la fois, reprise à la première question sans réponse
  - Enregistrement des réponses (cases à cocher ou texte libre)
  - Une seule participation par quiz
- Retour à la page demandée après la connexion (par exemple le lien d'un quiz)
- Nouveau style aux couleurs du logo, page d'accueil, menu du header selon le rôle
- Corrections avant le rendu :
  - Calcul de la note de l'école (tout cocher donnait la note maximale)
  - Résultats visibles seulement par le créateur du quiz
  - Bouton « Modifier quiz » manquant sur le dashboard entreprise
  - Fautes d'orthographe et libellés plus clairs
- Préparation du dossier final
