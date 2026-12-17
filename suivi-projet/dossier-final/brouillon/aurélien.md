COMPTE RENDU TECHNIQUE - AURÉLIEN POUPLIER (PROJET QUIZZEO)

14 décembre :

- Aide avec Hugo sur le début du schéma Merise (MCD/MLD).
- Mise en place de la base visuelle : header (avec logo), footer, page mentions légales et début de style.css aux couleurs du logo.
- Développement du menu déroulant en JS en haut à droite pour l'accès aux pages login et register.
- Début de la structure de cree.php.

15 décembre :

- Connexion à la BDD : création de Database.php et config.php en PDO.
- Page jouer.php : ajout de lien-quizz.js pour rediriger vers le bon quiz même si l'utilisateur ne rentre que l'ID.
- Création des maquettes des dashboards sur PowerPoint (.pptx).
- Dev du dashboard Utilisateur (utilisateur.php + classe + requête getQuizRepondus) : affiche l'historique des quiz faits et leur statut.
- Dev du dashboard École (ecole.php + classe + getMesQuiz + getNotesEleves) : affiche les quiz créés, le nb de réponses et calcule la note sur 20 des élèves quand le quiz est terminé.

16 décembre :

- Fin du dashboard Entreprise (entreprise.php) + création de resultats.php : requêtes getParticipants et getPourcentagesReponses pour afficher les répondants et les pourcentages par réponse (regroupés par question).
- Amélioration de copier-lien.js : copie l'URL complète et affiche "Copié !" pendant 2 secondes au clic.
- Dev complet du dashboard Admin (admin.php + getAllUtilisateurs + getAllQuiz + toggleStatut) : gestion activation/désactivation des comptes et des quiz.
- Sécurité & CSS : passage des actions admin de GET vers POST (formulaires avec inputs hidden + submit) pour éviter les modifications au F5, ajout de la fonction e() contre les failles XSS, et harmonisation du CSS des boutons et tableaux.

17 décembre :

- Nettoyage de la redirection sur admin.php (suppression de ob_start()).
- Correction des liens de redirection vers modifier.php.
- Création de la page profil.php (et app/fonctions/profil.php) pour modifier nom, prénom, mail et mot de passe avec confirmation.
