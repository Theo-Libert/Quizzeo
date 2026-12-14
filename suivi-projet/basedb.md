# Base pour merise

L'utilisateur doit ce connecter pour pouvoir faire ou acceder au quizz . = "obligatoire de ce connecter"
L'utilisateur peut créer un compte et choisit le rôle = "obligatoire de choisir rôle" choix : "Ecole, Entreprise , Public"
Dans la base de données on as dejà le compte admin
L'utilisateur doit donner un email un nom et un mot de passe et confirmation de mot passe et le sraut : activé ou desactiver.
dans la base de données on doit regarder si l'ardesse mail existe dejà a la creation si oui alors envoier erreur "compte dejà crée".
On doit recupérer un mot de passe hasher si le mot de passe est pas hasher ERREUR de service .
quand on se login on doit regarder avec le nom si le mot de passe que l'utilisateur donne qui sera hasher est le hash dans la base de donné .

Dans l'utilisateur doit avoir : "nom email mot de passe"
Dans Quiz doit avoir "nom_quiz le statut du quiz le nombre de question le nombre de reponse"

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
