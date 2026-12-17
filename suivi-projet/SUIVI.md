# Suivi Quizzeo

Colonne « Qui » : le responsable, rempli au fur et à mesure. Colonne « Fait » : on copie-colle ✅, une fois l'étape testée.
Les étapes 1, 2 et 3 se font dans l'ordre.

## Tâches

### Organisation

| Tâche                                                                                                               | Qui        | Fait |
| ------------------------------------------------------------------------------------------------------------------- | ---------- | ---- |
| Création du dépôt GitHub avec les trois membres collaborateurs                                                      | Théo       | ✅   |
| Push direct sur `main` bloqué (PR approuvées, travail par branches)                                                 | Théo       | ✅   |
| Ajout du PDF de consignes dans le dépôt                                                                             | Théo       | ✅   |
| Fichiers de suivi                                                                                                   | Théo       | ✅   |
| Première répartition des tâches                                                                                     | Théo, Hugo | ✅   |
| Lister les pages nécessaires                                                                                        | Théo       | ✅   |
| Lister les formulaires qui déclenchent des actions (inscription, connexion, création de quiz)                       | Théo       | ✅   |
| Réfléchir à la façon de répondre à un quiz : formulaire ? quelles balises HTML pour les questions et les réponses ? | Théo       | ✅   |

### Base de données

| Tâche                                                                 | Qui                  | Fait |
| --------------------------------------------------------------------- | -------------------- | ---- |
| Recherche des données pour le Looping                                 | Théo, Hugo, Aurélien | ✅   |
| MCD/MLD v1 dans Looping (avec catégorie de quiz et dernière activité) | Hugo                 | ✅   |
| Note sur les identifiants uniques                                     | Théo                 | ✅   |
| Revue du schéma : décisions prises (voir `basedb.md`)                 | Théo                 | ✅   |
| Changements du schéma appliqués dans Looping                          | Théo, Hugo           | ✅   |
| Captures E/A et MLD dans le dépôt                                     | Théo                 | ✅   |
| Script `schema.sql` dans le dépôt                                     | Théo                 | ✅   |
| Créer les tables dans phpMyAdmin avec `schema.sql`                    | Théo, Hugo, Aurélien | ✅   |
| Fichier de connexion à la base (sans vrai mot de passe)               | Aurélien             | ✅   |
| Compte admin (mot de passe haché) + comptes de test par rôle          | Théo                 | ✅   |

### 1. Créer et partager un quiz

| Tâche                                                                                                                                                           | Qui            | Fait |
| --------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------- | ---- |
| Formulaires d'inscription et de connexion (HTML de base)                                                                                                        | Hugo           | ✅   |
| Page « Jouer » : champ pour rejoindre un quiz avec son lien ou son id                                                                                           | Aurélien       | ✅   |
| Inscription d'une école (`register.php`) : vérifier mot de passe = confirmation et email libre, hacher le mot de passe, enregistrer en base avec le rôle choisi | Hugo           | ✅   |
| Captcha à l'inscription et à la connexion                                                                                                                       | Hugo           | ✅   |
| Connexion (`login.php`) : vérifier le captcha, l'email et le mot de passe, ouvrir la session, rediriger selon le rôle                                           | Hugo, Aurélien | ✅   |
| Pages protégées : connexion obligatoire sur tout le site, déconnexion                                                                                           | Théo           | ✅   |
| Dashboard école : liste de ses quiz et bouton « Nouveau quiz »                                                                                                  | Hugo, Aurélien | ✅   |
| Créer un quiz en brouillon et le rouvrir (`cree.php`) : titre, état « en cours d'écriture », id non devinable                                                   | Hugo, Aurélien | ✅   |
| Ajouter une question : QCM, points, bonne réponse, liste des questions déjà créées                                                                              | Hugo           | ✅   |
| Lancer le quiz (état « lancé »)                                                                                                                                 | Hugo           | ✅   |
| Générer le lien de participation                                                                                                                                | Aurélien       | ✅   |

### 2. Répondre et consulter les résultats

| Tâche                                                                                                            | Qui      | Fait |
| ---------------------------------------------------------------------------------------------------------------- | -------- | ---- |
| Compte utilisateur simple : inscription et connexion, et retour au quiz après la connexion si on vient d'un lien | Théo     | ✅   |
| Ouvrir le lien (`jouer.php`), répondre et enregistrer les réponses                                               | Théo     | ✅   |
| Dashboard utilisateur : liste des quiz déjà répondus                                                             | Aurélien | ✅   |
| Dashboard école : état de chaque quiz et nombre de réponses                                                      | Aurélien | ✅   |
| Clôturer un quiz (état « terminé ») et voir les noms avec les notes                                              | Aurélien | ✅   |

### 3. Compléter les autres fonctionnalités

| Tâche                                                                                                                                 | Qui            | Fait |
| ------------------------------------------------------------------------------------------------------------------------------------- | -------------- | ---- |
| Profil utilisateur : modifier nom, prénom, email, mot de passe                                                                        | Aurélien       | ✅   |
| Entreprise : dashboard, créer un questionnaire QCM (sans points), voir les noms et le pourcentage par réponse                         | Aurélien       | ✅   |
| Admin : listes des utilisateurs et des quiz avec leur statut, activer / désactiver comptes et quiz                                    | Aurélien       | ✅   |
| Compte désactivé : message de rejet à la connexion. Quiz désactivé : visible par son propriétaire, indisponible pour les utilisateurs | Hugo, Aurélien | ✅   |

### Tout au long du projet

| Tâche                             | Qui                  | Fait |
| --------------------------------- | -------------------- | ---- |
| Templates header, footer, index   | Théo                 | ✅   |
| Header, footer, logo, CSS de base | Aurélien             | ✅   |
| Mentions légales                  | Aurélien             | ✅   |
| Style cohérent avec le logo       | Aurélien, Théo       | ✅   |
| HTML et CSS de toutes les pages   | Aurélien, Théo       | ✅   |
| Menu selon le rôle                | Théo                 | ✅   |
| Test complet, un compte par rôle  | Théo, Hugo, Aurélien |      |

### Corrections avant le rendu

| Correction                                                                                                         | Fait |
| ------------------------------------------------------------------------------------------------------------------ | ---- |
| Note de l'école : ne donner les points d'une question que si les cases cochées sont exactement les bonnes réponses | ✅   |
| `resultats.php` : n'afficher les résultats qu'au propriétaire du quiz                                              | ✅   |
| Dashboard entreprise : bouton « Modifier quiz » pour pouvoir lancer et clôturer                                    | ✅   |
| Orthographe, boutons plus clairs, statuts lisibles, vouvoiement partout                                            | ✅   |

## Notes

| Note                                                                                                                                                                                                                                                                 | Qui  | Fait |
| -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---- | ---- |
| Faire en sorte que le titre de la page affiche le nom de la page a laquelle elle correspond<br>(En gros dans le header a la balise <title> faut metre une variable et les définir dans chaque fichier php)<br>(Voir pour metre une valeur par défaut, genre Quizzeo) |      |      |
| Voir si le `$pdo = Database::getConnexion();` peut etre centralisé dans le fichier de fonction commun plutot que de le définir sur chaque page où on en as besoin                                                                                                    |      |      |
| Un joueur ne participe qu'une fois à un quiz : s'il quitte en cours de route, il reprend à la première question sans réponse                                                                                                                                         | Théo | ✅   |
| Voir pour mettre au propre le css avant le rendu                                                                                                                                                                                                                     | Théo | ✅   |
| Faire en sorte d'afficher les réponses en texte libre dans les dashboards des entreprises et ecoles                                                                                                                                                                                                                                                                     |      |     |

## Bonus demandés par le projet

| Bonus                                                     | Qui      | Fait |
| --------------------------------------------------------- | -------- | ---- |
| Petites animations (demandées, pas obligatoires)          | Théo     | ✅   |
| Liste des utilisateurs connectés côté admin (optionnelle) | Aurélien | ✅   |
| Entreprise : réponse libre en plus du QCM                 | Hugo     | ✅   |
| Réserver le quiz à certains utilisateurs                  |          |      |

## Nos idées

| Idée                                                                               | Qui  | Fait |
| ---------------------------------------------------------------------------------- | ---- | ---- |
| Regarder l'arborescence des fichiers et la remettre au propre                      | Théo | ✅   |
| Héberger le site sur un LXC Proxmox avec un tunnel Cloudflare                      | Théo | ✅   |
| Si un compte type utilisateur simple est sélectionné, prénom obligatoire           | Hugo | ✅   |
| Avec js faire en sorte d'afficher plus ou moins de questions dans la modif du quiz |      |      |

## À rendre

| Livrable                                                                  | Qui | Fait |
| ------------------------------------------------------------------------- | --- | ---- |
| Suivi (ce dossier)                                                        |     |      |
| Schémas UML / MCD / MLD                                                   |     |      |
| Justification de la base SQL (consigne du prof, le PDF parle de fichiers) |     |      |
| Historique Git : commits journaliers, signés de chacun                    |     |      |
| Doc d'installation et d'utilisation                                       |     |      |
| Archive du code                                                           |     |      |
| Démo préparée                                                             |     |      |
