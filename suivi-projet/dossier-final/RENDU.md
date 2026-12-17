# Quizzeo – Dossier de projet

Théo Libert, Hugo Michel, Aurélien Pouplier – Bachelor 1, IPSSI – décembre 2026

Dépôt GitHub : [github.com/Theo-Libert/Quizzeo](https://github.com/Theo-Libert/Quizzeo)

> **Version de référence : le PDF.** Merci de lire en priorité [Quizzeo-dossier.pdf](Quizzeo-dossier.pdf). Ce fichier Markdown est une copie de secours : le contenu est le même, mais le PDF est plus lisible (schémas mis en forme, code coloré).

## 1. Le projet

Quizzeo est un site pour créer des quiz et y répondre en ligne.

- Une **école** crée des quiz notés pour ses élèves.
- Une **entreprise** crée des questionnaires de satisfaction.
- Un **utilisateur** reçoit un lien et répond au quiz.
- Un **administrateur** surveille les comptes et les quiz.

Quand un quiz est terminé, son créateur voit les résultats : les notes pour une école, les pourcentages de réponses pour une entreprise.

| Outil | Ce qu'on a utilisé |
| --- | --- |
| Langages | PHP (sans framework), HTML, CSS, un peu de JavaScript |
| Base de données | MySQL avec phpMyAdmin, schéma fait en Merise avec Looping |
| En local | Laragon |
| En équipe | Git, GitHub et VS Code |

Le code est rangé dans deux dossiers :

- `public/` : les pages du site, le CSS, le JavaScript et les images. C'est le seul dossier accessible depuis le navigateur.
- `app/` : tout le reste (classes, fonctions, tableaux de bord, header et footer, fichiers SQL).

![Les rôles](images/schema-roles.png)

## 2. Notre organisation

- **Une branche par fonctionnalité.** Personne ne pouvait modifier `main` directement. Chaque ajout passait par une Pull Request, relue par un autre membre avant d'être fusionnée. Il y en a eu 47 au total.
- **Un suivi en Markdown.** La branche `SUIVI` contient la liste des tâches (qui fait quoi, ce qui est fini), nos choix sur la base de données, la liste des pages et nos questions.
- **Des commits tous les jours**, pour chacun de nous.

Le déroulé de la semaine :

- **Lundi** : organisation, répartition des tâches et schéma de la base.
- **Mardi** : base de données, inscription, connexion et rangement du dépôt.
- **Mercredi** : création des quiz et tableaux de bord.
- **Jeudi** : réponse aux quiz, lancement et clôture, style, corrections et tests.
- **Vendredi** : présentation.

À savoir pour lire l'historique Git : Hugo apparaît sous trois noms (`Hugo Michel`, `Kazuhiro2nd` et `Hugo-Michel-Dev`), et Aurélien sous deux (`Aurélien Pouplier` et `Aurelien-Pouplier`).

## 3. Qui a fait quoi

**Théo** – chef de projet et intégrateur

- Coordination du projet : répartition des tâches et suivi de l'avancement.
- Organisation : dépôt GitHub, fichiers de suivi, liste des pages.
- Base de données : revue du schéma, fichier `schema.sql` et données de test.
- Rangement du code dans `public/` et `app/`.
- Connexion obligatoire sur tout le site, déconnexion, retour au quiz après la connexion.
- Page « Jouer » : répondre à un quiz.
- Menu selon le rôle, nouveau style du site et page d'accueil.
- Corrections de fin de projet : calcul des notes, accès aux résultats, orthographe.

**Hugo** – développeur back-end et données

- Schéma Merise dans Looping.
- Inscription, connexion et captcha.
- Fonction `e()` contre les failles XSS.
- Classes pour les quiz, les questions et les réponses.
- Création et modification d'un quiz, de ses questions et de ses réponses.
- Réponse libre pour les entreprises.
- Lancement et clôture d'un quiz, avec les vérifications.

**Aurélien** – développeur front-end et tableaux de bord

- Header, footer, logo, mentions légales et premier CSS.
- Connexion à la base de données.
- Maquettes et tableaux de bord des quatre rôles, avec leurs requêtes.
- Page des résultats (notes, participants, pourcentages).
- Page profil.
- Scripts « Copier le lien » et « Rejoindre un quiz ».

Les requêtes des tableaux de bord ont été écrites par Aurélien, puis déplacées par Théo dans `app/fonctions/dashboard.php`. C'est pour ça que Git les attribue à Théo.

Le détail jour par jour est en annexe.

## 4. Comment le site répond au sujet

### Les rôles

- On choisit son rôle en s'inscrivant : école, entreprise ou utilisateur.
- L'administrateur est unique. Son compte existe déjà dans la base.
- La page `dashboard.php` affiche le tableau de bord du rôle de la personne connectée.
- Le menu en haut du site change aussi selon le rôle.
- L'administrateur voit tous les comptes et tous les quiz. Il peut les activer ou les désactiver.
- Le sujet parle d'un « rôle école » dans la partie Entreprise. C'est une erreur de copier-coller dans le sujet : nous avons bien suivi le rôle entreprise.

### La connexion

![Parcours de connexion](images/schema-connexion.png)

- Il faut être connecté pour voir le site. Seules l'accueil, les mentions légales, la connexion et l'inscription sont publiques.
- À l'inscription, on vérifie :
  - un captcha (une addition à faire) ;
  - un nom de 2 à 50 caractères ;
  - un email valide et pas déjà utilisé ;
  - un mot de passe d'au moins 8 caractères, enregistré haché.
- Un compte désactivé ne peut pas se connecter.

Le code de la connexion est expliqué dans la partie 6.

### La vie d'un quiz

![Cycle de vie d'un quiz](images/schema-cycle.png)

Un quiz passe par trois étapes, toujours dans cet ordre.

1. **En cours d'écriture.** Le créateur ajoute ses questions (50 au maximum) et jusqu'à 8 réponses par question. Chaque question doit avoir au moins une bonne réponse.
2. **Lancé.** Le créateur partage le lien. Les utilisateurs peuvent répondre, mais le quiz ne peut plus être modifié.
3. **Terminé.** Plus personne ne peut répondre. Le créateur voit les résultats.

Ces changements sont **définitifs** : on ne peut pas revenir en arrière. Un quiz lancé ne repasse jamais en écriture, et un quiz terminé ne peut plus être relancé.

On ne peut pas lancer un quiz vide, ni un quiz dont une question n'a pas de réponse.

L'identifiant d'un quiz est une suite de caractères impossible à deviner. Comme il apparaît dans le lien partagé, personne ne peut trouver les quiz des autres en changeant un numéro.

### Répondre à un quiz

- L'utilisateur ouvre le lien, ou colle l'identifiant du quiz dans la page « Jouer ».
- Le site refuse un quiz qui n'existe pas, pas encore lancé, terminé ou désactivé.
- Les questions s'affichent une par une.
- Toutes les réponses sont des cases à cocher. Comme ça, l'élève ne sait pas combien de réponses sont bonnes.
- On ne répond qu'une fois à un quiz. Si on quitte en cours de route, on reprend là où on s'était arrêté.

### Les résultats

- **École** : le nom de chaque élève et sa note sur 20.
- **Entreprise** : la liste des participants et le pourcentage de chaque réponse.
- Seul le créateur du quiz peut voir ses résultats.
- L'utilisateur retrouve sur son tableau de bord les quiz auxquels il a répondu.
- Tout le monde peut modifier son profil : nom, prénom, email et mot de passe.

## 5. La base de données

![Modèle logique de la base](../database/MLD.png)

La base a cinq tables :

| Table | Ce qu'elle contient |
| --- | --- |
| `utilisateur` | Les comptes, avec leur rôle et s'ils sont actifs ou non |
| `quiz` | Le titre, l'étape (écriture, lancé, terminé), actif ou non, et le créateur |
| `question` | Le texte, l'ordre et les points |
| `reponse` | Le texte, si c'est une bonne réponse, et si c'est une case à cocher ou un texte libre |
| `repondre` | Les réponses de chaque utilisateur, avec la date et le texte des réponses libres |

**Pourquoi une base SQL et pas des fichiers ?**

Le sujet propose de ranger les données dans des fichiers. Notre professeur nous a demandé d'utiliser une base SQL, avec Merise et phpMyAdmin. C'est aussi plus adapté à notre projet :

- les données sont liées entre elles : un utilisateur crée des quiz, qui ont des questions, qui ont des réponses ;
- la base vérifie ces liens toute seule, et empêche deux comptes d'avoir le même email ;
- les calculs (nombre de réponses, notes, pourcentages) se font directement avec des requêtes ;
- plusieurs personnes peuvent répondre en même temps sans risque d'écraser un fichier.

## 6. Deux fonctions expliquées

### La connexion obligatoire et le retour au quiz

`app/fonctions/commun.php`, lignes 28 à 35

```php
// Toutes les pages demandent la connexion, sauf celles qui mettent
// $pagePublique = true; avant de require_once ce fichier.
if (!isset($pagePublique) && !isset($_SESSION['utilisateur'])) {
    // On retient la page demandée pour y revenir après la connexion
    $_SESSION['retour'] = $_SERVER['REQUEST_URI'];
    header('Location: ' . ($base ?? '') . 'compte/login.php');
    exit();
}
```

Toutes les pages chargent le fichier `commun.php`. Ce bout de code vérifie si quelqu'un est connecté.

- Si personne n'est connecté, on garde en mémoire l'adresse de la page demandée (`$_SESSION['retour']`).
- Puis on envoie la personne vers la page de connexion.
- Les pages publiques (accueil, connexion…) mettent `$pagePublique = true` pour ne pas être bloquées.

Grâce à ça, les autres pages n'ont pas besoin de vérifier la connexion elles-mêmes.

`app/fonctions/login.php`, lignes 27 à 48

```php
if (
    $utilisateur === false
    || !password_verify($mdp, $utilisateur['mdp'])
    || !$utilisateur['compte_actif']
) {
    $erreur['connexion'] = "Email ou mot de passe incorrect, ou compte désactivé";
} else {
    $stmt = $pdo->prepare('UPDATE utilisateur SET last_activity = NOW() WHERE id_utilisateur = :id');
    $stmt->execute(['id' => $utilisateur['id_utilisateur']]);

    session_regenerate_id(true);
    $_SESSION['utilisateur'] = [
        'id'   => $utilisateur['id_utilisateur'],
        'nom'  => $utilisateur['nom'],
        'prenom' => $utilisateur['prenom'],
        'role' => $utilisateur['role'],
    ];
    // Retour à la page d'où on vient, sinon dashboard
    $retour = $_SESSION['retour'] ?? '../dashboard.php';
    unset($_SESSION['retour']);
    header('Location: ' . $retour);
    exit;
```

Ce code est la fin de la connexion, après la vérification du captcha.

- On refuse la connexion dans trois cas : l'email n'existe pas, le mot de passe est faux, ou le compte est désactivé.
- Le mot de passe n'est jamais comparé en clair : `password_verify` le compare à sa version hachée.
- Le message d'erreur est le même dans les trois cas. Comme ça, on ne dit pas à un pirate ce qui a échoué.
- Si tout est bon, on enregistre dans la session l'id, le nom, le prénom et le rôle.
- Enfin, on renvoie vers la page gardée en mémoire, ou vers le tableau de bord.

Exemple : un élève clique sur le lien d'un quiz sans être connecté. Il passe par la connexion, puis arrive directement sur le quiz.

### La reprise d'un quiz : une seule participation

`app/fonctions/jouer.php`, lignes 39 à 58

```php
function getQuestionsRepondues(PDO $pdo, string $id_utilisateur, string $id_quiz): array
{
    $stmt = $pdo->prepare(
        'SELECT DISTINCT question.id_question
         FROM repondre
         JOIN reponse ON repondre.id_reponse = reponse.id_reponse
         JOIN question ON reponse.id_question = question.id_question
         WHERE repondre.id_utilisateur = :id_utilisateur
         AND question.id_quiz = :id_quiz'
    );
    $stmt->execute(['id_utilisateur' => $id_utilisateur, 'id_quiz' => $id_quiz]);
    $lignes = $stmt->fetchAll();

    $ids = [];
    foreach ($lignes as $ligne) {
        $ids[] = (int) $ligne['id_question'];
    }

    return $ids;
}
```

Cette fonction cherche les questions auxquelles le joueur a déjà répondu, dans un quiz donné.

- La requête part de ses réponses enregistrées (`repondre`), puis remonte à la question de chaque réponse.
- `DISTINCT` garde chaque question une seule fois, même s'il a coché plusieurs cases.
- La fonction renvoie la liste des numéros de ces questions.

`public/quiz/jouer.php`, lignes 29 à 38

```php
$questions_repondues = getQuestionsRepondues($pdo, $_SESSION['utilisateur']['id'], $id_quiz);
$nb_repondues = count($questions_repondues);

if (empty($questions)) {
    $erreur['quiz'] = 'Ce quiz n\'a pas de question.';
} elseif ($nb_repondues >= count($questions)) {
    $erreur['quiz'] = 'Vous avez déjà répondu à ce quiz.';
} else {
    $question = $questions[$nb_repondues];
    $numero = $nb_repondues + 1;
```

La page « Jouer » utilise cette liste pour savoir quoi afficher.

- On compte les questions déjà répondues (`$nb_repondues`).
- Si ce nombre est égal au nombre de questions du quiz, le joueur a tout fait : on affiche « Vous avez déjà répondu à ce quiz ».
- Sinon, on affiche la question suivante. Les questions sont rangées dans l'ordre, et le tableau commence à 0 : avec 2 questions déjà répondues, `$questions[2]` est la 3e question.

Exemple : un élève répond aux deux premières questions, puis ferme la page. Quand il rouvre le lien, il arrive directement à la question 3. Une fois la dernière question validée, il ne peut plus repasser le quiz.

## 7. Ce qu'on ajouterait avec plus de temps

- **Choisir une catégorie** pour chaque quiz. Elle est déjà prévue dans la base de données.
- **Afficher les réponses libres** aux entreprises. Aujourd'hui, elles sont enregistrées mais pas encore affichées (le sujet demande seulement les pourcentages des cases à cocher).
- **Montrer sa note à l'élève** sur son tableau de bord. Pour l'instant, il voit seulement la liste des quiz auxquels il a répondu.
- **Réserver un quiz** à certains utilisateurs (un bonus du sujet).
- **Afficher les utilisateurs connectés** à l'administrateur (un bonus du sujet).
- **Petits détails** : un titre d'onglet différent pour chaque page, et la connexion à la base ouverte à un seul endroit au lieu de chaque fichier.

## 8. Installer et utiliser le site

1. Installer [Laragon](https://laragon.org) et copier le projet dans `C:\laragon\www\Quizzeo`.
2. Lancer Laragon, ouvrir phpMyAdmin et créer une base nommée `quizzeo` (en `utf8mb4`).
3. Importer `app/sql/schema.sql` (les tables), puis `app/sql/donnees_test.sql` (les données de test).
4. Vérifier `app/config.php`. Par défaut : utilisateur `root`, sans mot de passe, sur `localhost`, comme dans Laragon.
5. Ouvrir `http://quizzeo.test/public/` dans le navigateur.

**Version en ligne.** Pour la démonstration et pour tester à plusieurs, Théo a aussi hébergé le site sur son propre serveur : [quizzeo.thelib.fr](https://quizzeo.thelib.fr), en HTTPS, mis à jour automatiquement à chaque modification de `main`. L'accès est protégé par un mot de passe, que nous pouvons donner sur demande. C'est un serveur de test : il peut ne plus être en ligne au moment où ce dossier est lu.

Les comptes de test ont tous le mot de passe `Test1234!` :

| Rôle | Email |
| --- | --- |
| Administrateur | `admin@quizzeo.test` |
| École | `lycee.dupont@quizzeo.test`, `college.martin@quizzeo.test` |
| Entreprise | `techcorp@quizzeo.test`, `batipro@quizzeo.test` |
| Utilisateur | `camille.moreau@quizzeo.test`, `lucas.bernard@quizzeo.test`, `sarah.petit@quizzeo.test`, `hugo.roux@quizzeo.test` |
| Utilisateur désactivé | `emma.leroy@quizzeo.test` |

Pour tester tout le parcours :

1. Se connecter avec une école et créer un quiz.
2. Ajouter des questions et leurs réponses, lancer le quiz, puis copier le lien.
3. Ouvrir le lien avec un utilisateur et répondre.
4. Revenir sur l'école, clôturer le quiz et regarder les notes.

## Conclusion : l'utilisation de l'IA

Ce dossier a été rédigé avec l'aide d'une IA (Claude), à partir de notre code, de l'historique Git et de nos notes de chaque jour. Nous l'avons ensuite relu et corrigé tous les trois pendant environ trois heures, pour vérifier que tout correspond bien à ce que nous avons fait et à ce que nous voulions dire.

## Annexe : la semaine jour par jour

| Jour | Théo | Hugo | Aurélien |
| --- | --- | --- | --- |
| Lundi 14 | Dépôt GitHub, répartition des tâches, liste des pages, fichiers de départ vides pour le header, le footer et l'accueil, revue du schéma | Premier tableau de suivi, schéma Merise dans Looping, pages d'inscription et de connexion | Aide au schéma Merise, header, footer, logo, mentions légales, début du CSS, menu déroulant |
| Mardi 15 | Fichiers de suivi, `schema.sql`, rangement en `public/` et `app/`, données de test | Vérifications de l'inscription et de la connexion, mot de passe haché, captcha, fonction `e()` | Connexion à la base, page « Jouer », maquettes, tableaux de bord utilisateur et école |
| Mercredi 16 | Requêtes rangées dans `dashboard.php`, déconnexion, connexion obligatoire partout, début de la page « Jouer » | Création et modification des quiz, questions et réponses, règles de validation | Tableau de bord entreprise, page des résultats, « Copier le lien », tableau de bord admin, `e()` sur ses pages |
| Jeudi 17 | Fin de la page « Jouer », retour au quiz après connexion, style, accueil, menu par rôle, corrections | Lancement et clôture d'un quiz, prénom obligatoire pour un utilisateur | Corrections et ajouts sur les tableaux de bord et la page des résultats (boutons « Voir les résultats » et « Modifier quiz », sécurité XSS, redirections), page profil |
