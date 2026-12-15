# Pages et formulaires

Connexion obligatoire sur toutes les pages, sauf `register.php` et `login.php`.

## Pages

| Page | Qui la voit | Ce qu'elle affiche | Actions | Mène à |
| --- | --- | --- | --- | --- |
| `index.php` | tout utilisateur connecté | accueil | liens du menu | Jouer, Créer, `dashboard.php` |
| `register.php` | visiteur | formulaire d'inscription | S'inscrire | `login.php` |
| `login.php` | visiteur | formulaire de connexion | Se connecter | `dashboard.php`, ou le quiz d'où l'on vient |
| `deconnexion.php` | tout utilisateur connecté | rien | ferme la session | `login.php` |
| `jouer.php` | tout utilisateur connecté | champ pour coller un lien ou un id | Rejoindre | `quizz.php?id=…` |
| `quizz.php` | tout utilisateur connecté | les questions et réponses d'un quiz lancé | Envoyer les réponses | `dashboard.php` |
| `cree.php` | école, entreprise | formulaire de quiz, questions déjà créées avec leurs réponses | Enregistrer, ajouter une question, lancer le quiz | `dashboard.php` |
| `dashboard.php` | tout utilisateur connecté | rien lui-même : inclut le dashboard du rôle avec `require_once` | aucune | aucune |
| `dashboard-ecole.php` (inclus) | école | ses quiz avec état et nombre de réponses | Nouveau quiz, rouvrir un brouillon, lancer, clôturer | `cree.php`, `resultats.php` |
| `dashboard-entreprise.php` (inclus) | entreprise | ses quiz avec état et nombre de réponses | Nouveau quiz, rouvrir un brouillon, lancer, clôturer | `cree.php`, `resultats.php` |
| `resultats.php?id=…` | école, entreprise (propriétaire, quiz terminé) | école : noms et notes ; entreprise : noms et pourcentage par réponse | aucune | `dashboard.php` |
| `dashboard-utilisateur.php` (inclus) | utilisateur | quiz déjà répondus | ouvrir le profil | `profil.php` |
| `profil.php` | utilisateur | nom, prénom, email | modifier ses informations et son mot de passe | `dashboard.php` |
| `dashboard-admin.php` (inclus) | admin | liste des utilisateurs, liste des quiz avec leur statut, utilisateurs connectés (optionnel) | activer / désactiver un compte ou un quiz | aucune |
| `base-legal.php` | tout utilisateur connecté | mentions légales | aucune | aucune |

## Formulaires

| Formulaire | Page | Champs | Ce que fait le PHP | Mène à |
| --- | --- | --- | --- | --- |
| Inscription | `register.php` | nom, prénom (facultatif, à ajouter), email, mot de passe, confirmation, rôle (école, entreprise, utilisateur), captcha | vérifie le captcha, mot de passe = confirmation, email libre ; hache le mot de passe ; crée le compte actif | `login.php` |
| Connexion | `login.php` | email, mot de passe, captcha | vérifie le captcha, l'email et le mot de passe ; rejette un compte désactivé ; ouvre la session ; met à jour la dernière activité | `dashboard.php` |
| Rejoindre un quiz | `jouer.php` | lien ou id | aucun, un script redirige | `quizz.php?id=…` |
| Création de quiz | `cree.php` | titre, catégorie (facultative) | génère un id non devinable ; état « en cours d'écriture » ; créateur = utilisateur connecté | `cree.php`, pour ajouter des questions |
| Ajout d'une question | `cree.php` | titre de la question, points (école ; 1 pour l'entreprise), réponses avec la ou les bonnes | enregistre la question et ses réponses ; affiche la liste des questions déjà créées | `cree.php` |
| Lancer ou clôturer un quiz | dashboards école et entreprise | boutons | passe l'état à « lancé » (génère le lien) puis « terminé » | `dashboard.php` |
| Répondre à un quiz | `quizz.php` | une ou plusieurs réponses par question | enregistre les réponses ; refuse un quiz désactivé ou non lancé | `dashboard.php` |
| Profil | `profil.php` | nom, prénom, email, mot de passe | met à jour l'utilisateur | `profil.php` |
| Activer / désactiver | `dashboard-admin.php` | boutons par compte et par quiz | change `compte_actif` ou `quiz_actif` | `dashboard.php` |
