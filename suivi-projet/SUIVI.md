# Suivi Quizzeo

Liste des tâches de l'équipe. Colonne « Qui » : le responsable. Colonne « Fait » : on copie-colle l'emoji ✅ quand la tâche est finie.
Dans chaque tableau, les tâches à faire sont en haut et les tâches faites en bas.
Sections : tâches, bonus du projet, nos idées, questions à poser, blocages, ce qu'il faut rendre.
Le détail de la base de données est dans `database/basedb.md`.

## Tâches

### Organisation

| Tâche                                                                                                               | Qui        | Fait |
| ------------------------------------------------------------------------------------------------------------------- | ---------- | ---- |
| Répartir les tâches                                                                                                 |            |      |
| Lister les pages nécessaires et faire des petits dessins papier de chaque visuel                                    |            |      |
| Lister les formulaires qui déclenchent des actions (inscription, connexion, création de quiz)                       |            |      |
| Réfléchir à la façon de répondre à un quiz : formulaire ? quelles balises HTML pour les questions et les réponses ? |            |      |
| Création du dépôt GitHub avec les trois membres collaborateurs                                                      | Théo       | ✅   |
| Push direct sur `main` bloqué (PR approuvées, travail par branches)                                                 | Théo       | ✅   |
| Ajout du PDF de consignes dans le dépôt                                                                             | Théo       | ✅   |
| Fichiers de suivi                                                                                                   | Théo       | ✅   |
| Première répartition des tâches                                                                                     | Théo, Hugo | ✅   |

### Base de données

| Tâche                                                                 | Qui                  | Fait |
| --------------------------------------------------------------------- | -------------------- | ---- |
| Créer les tables dans phpMyAdmin + script `.sql` dans le dépôt        |                      |      |
| Fichier de connexion à la base (sans vrai mot de passe)               |                      |      |
| Compte admin (mot de passe haché) + comptes de test par rôle          |                      |      |
| Recherche des données pour le Looping                                 | Théo, Hugo, Aurélien | ✅   |
| MCD/MLD v1 dans Looping (avec catégorie de quiz et dernière activité) | Hugo                 | ✅   |
| Note sur les identifiants uniques                                     | Théo                 | ✅   |
| Revue du schéma : décisions prises (voir `basedb.md`)                 | Théo                 | ✅   |
| Changements du schéma appliqués dans Looping                          | Théo, Hugo           | ✅   |

### Interface

| Tâche                                                       | Qui      | Fait |
| ----------------------------------------------------------- | -------- | ---- |
| Style cohérent avec le logo                                 |          |      |
| Création du HTML et du CSS de toutes les pages              | Aurélien |      |
| Gestion visuelle du site                                    | Aurélien |      |
| Menu selon le rôle (liens `user.php` / `compte.php` cassés) |          |      |
| Templates header, footer, index                             | Théo     | ✅   |
| Header, footer, logo, CSS de base                           | Aurélien | ✅   |
| Mentions légales                                            | Aurélien | ✅   |

### Inscription / connexion

| Tâche                                                       | Qui  | Fait |
| ----------------------------------------------------------- | ---- | ---- |
| Créer les 4 rôles (admin, école, entreprise, utilisateur)   |      |      |
| Inscription : nom, email, mot de passe + confirmation, rôle |      |      |
| Captcha                                                     |      |      |
| Email déjà utilisé : « compte déjà créé »                   |      |      |
| Mot de passe haché / vérifié                                |      |      |
| Connexion, déconnexion, sessions                            |      |      |
| Pages protégées (connexion obligatoire)                     |      |      |
| Rejet des comptes désactivés                                |      |      |
| Redirection selon le rôle                                   |      |      |
| Formulaires d'inscription et de connexion (base)            | Hugo | ✅   |

### Création de quiz

| Tâche                                                                             | Qui | Fait |
| --------------------------------------------------------------------------------- | --- | ---- |
| Formulaire : nom, questions, réponses, avec la liste des questions déjà créées    |     |      |
| École : points + bonne réponse                                                    |     |      |
| Entreprise : QCM (pas de points)                                                  |     |      |
| États : en cours d'écriture / lancé / terminé                                     |     |      |
| Publication du quiz                                                               |     |      |
| Catégorie du quiz dans le formulaire (obligatoire en base)                        |     |      |
| Lien d'accès direct (id non devinable)                                            |     |      |
| Quiz désactivé : visible par son propriétaire, indisponible pour les utilisateurs |     |      |

### Répondre à un quiz

| Tâche                                   | Qui | Fait |
| --------------------------------------- | --- | ---- |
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
