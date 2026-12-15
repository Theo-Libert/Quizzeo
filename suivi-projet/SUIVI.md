# Suivi Quizzeo

Colonne « Qui » : le responsable, rempli au fur et à mesure. Colonne « Fait » : on copie-colle ✅.

## Tâches

### Organisation

| Tâche                                                                                                               | Qui        | Fait |
| ------------------------------------------------------------------------------------------------------------------- | ---------- | ---- |
| Création du dépôt GitHub avec les trois membres collaborateurs                                                      | Théo       | ✅   |
| Push direct sur `main` bloqué (PR approuvées, travail par branches)                                                 | Théo       | ✅   |
| Ajout du PDF de consignes dans le dépôt                                                                             | Théo       | ✅   |
| Fichiers de suivi                                                                                                   | Théo       | ✅   |
| Première répartition des tâches                                                                                     | Théo, Hugo | ✅   |
| Lister les pages nécessaires et faire des petits dessins papier de chaque visuel                                    | Théo           |      |
| Lister les formulaires qui déclenchent des actions (inscription, connexion, création de quiz)                       | Théo           |      |
| Réfléchir à la façon de répondre à un quiz : formulaire ? quelles balises HTML pour les questions et les réponses ? |            |      |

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
| Créer les tables dans phpMyAdmin avec `schema.sql`                    | Théo, Hugo, Aurélien                     |     |
| Fichier de connexion à la base (sans vrai mot de passe)               | Théo                     |      |
| Compte admin (mot de passe haché) + comptes de test par rôle          |                      |      |

### Interface

| Tâche                                                       | Qui      | Fait |
| ----------------------------------------------------------- | -------- | ---- |
| Templates header, footer, index                             | Théo     | ✅   |
| Header, footer, logo, CSS de base                           | Aurélien | ✅   |
| Mentions légales                                            | Aurélien | ✅   |
| Style cohérent avec le logo                                 | Aurélien         |      |
| Création du HTML et du CSS de toutes les pages              | Aurélien |      |
| Gestion visuelle du site                                    | Aurélien |      |
| Menu selon le rôle (liens `user.php` / `compte.php` cassés) |          |      |

### Inscription / connexion

| Tâche                                                       | Qui  | Fait |
| ----------------------------------------------------------- | ---- | ---- |
| Formulaires d'inscription et de connexion (base)            | Hugo | ✅   |
| Créer les 4 rôles (admin, école, entreprise, utilisateur)   | Aurélien     |      |
| Inscription : nom, email, mot de passe + confirmation, rôle | Aurélien     |      |
| Captcha                                                     | Hugo     |      |
| Email déjà utilisé : « compte déjà créé »                   |      |      |
| Mot de passe haché / vérifié                                |      |      |
| Connexion, déconnexion, sessions                            |      |      |
| Pages protégées (connexion obligatoire)                     |      |      |
| Rejet des comptes désactivés                                |      |      |
| Redirection selon le rôle                                   |      |      |
| Lien de quiz sans être connecté : retour au quiz après la connexion |      |      |

### Création de quiz

| Tâche                                                                             | Qui | Fait |
| --------------------------------------------------------------------------------- | --- | ---- |
| Formulaire : nom, questions, réponses, avec la liste des questions déjà créées    |     |      |
| École : points + bonne réponse                                                    |     |      |
| Entreprise : QCM (pas de points)                                                  |     |      |
| États : en cours d'écriture / lancé / terminé                                     |     |      |
| Publication du quiz                                                               |     |      |
| Catégorie du quiz dans le formulaire (facultative)                                |     |      |
| Lien d'accès direct (id non devinable)                                            |     |      |
| Quiz désactivé : visible par son propriétaire, indisponible pour les utilisateurs |     |      |

### Répondre à un quiz

| Tâche                                   | Qui | Fait |
| --------------------------------------- | --- | ---- |
| Page Jouer : champ pour rejoindre un quiz avec son lien ou son id | Aurélien | ✅    |
| Page de réponse via le lien             |     |      |
| Enregistrement des réponses             |     |      |
| Note (école), pourcentages (entreprise) |     |      |

### Dashboards

| Tâche                                                                                                | Qui | Fait |
| ---------------------------------------------------------------------------------------------------- | --- | ---- |
| Admin : listes utilisateurs et quiz (avec statut de chaque quiz), activer/désactiver comptes et quiz |     |      |
| École : mes quiz (état, nb réponses), nouveau quiz, noms + notes                                     |     |      |
| Entreprise : mes quiz (état, nb réponses), nouveau quiz, noms + pourcentages                         |     |      |
| Utilisateur : quiz répondus + profil (nom, prénom, email, mot de passe)                              |     |      |

### Test

| Tâche                            | Qui | Fait |
| -------------------------------- | --- | ---- |
| Test complet, un compte par rôle |     |      |

## Bonus demandés par le projet

| Bonus                                                     | Qui | Fait |
| --------------------------------------------------------- | --- | ---- |
| Petites animations (demandées, pas obligatoires)          |     |      |
| Liste des utilisateurs connectés côté admin (optionnelle) |     |      |
| Entreprise : réponse libre en plus du QCM                 |     |      |
| Réserver le quiz à certains utilisateurs                  |     |      |

## Nos idées

| Idée                                                                                 | Qui | Fait |
| ------------------------------------------------------------------------------------ | --- | ---- |
| Regarder l'arborescence des fichiers et la remettre au propre                        |     |      |
| Bonus, tout à la fin : héberger le site sur un LXC Proxmox avec un tunnel Cloudflare |     |      |

## À demander

- PDF, partie Entreprise : « rôle école », coquille ?
- Répondre plusieurs fois au même quiz ?
- Calcul de la note d'une école ?
- Type de captcha ?

## Blocages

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
