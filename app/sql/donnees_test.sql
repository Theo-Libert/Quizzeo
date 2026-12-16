-- Quizzeo : jeu de données de test
--
-- À lancer après schema.sql.
-- Relançable : supprime puis recrée les lignes dont l'id commence par « test- ».
--
-- Contenu : 10 utilisateurs, 8 quiz, 40 questions, réponses des utilisateurs.
--
-- Mot de passe de tous les comptes : Test1234!
--
-- Comptes (e-mail : rôle) :
--   admin@quizzeo.test : admin
--   lycee.dupont@quizzeo.test : ecole
--   college.martin@quizzeo.test : ecole
--   techcorp@quizzeo.test : entreprise
--   batipro@quizzeo.test : entreprise
--   camille.moreau@quizzeo.test : user
--   lucas.bernard@quizzeo.test : user
--   sarah.petit@quizzeo.test : user
--   hugo.roux@quizzeo.test : user
--   emma.leroy@quizzeo.test : user (désactivé)

USE quizzeo;

-- 1) Nettoyage
DELETE FROM repondre
 WHERE id_utilisateur LIKE 'test-%'
    OR id_reponse IN (SELECT r.id_reponse
                        FROM reponse r
                        JOIN question qu ON qu.id_question = r.id_question
                       WHERE qu.id_quiz LIKE 'test-%');
DELETE FROM reponse
 WHERE id_question IN (SELECT id_question FROM question WHERE id_quiz LIKE 'test-%');
DELETE FROM question WHERE id_quiz LIKE 'test-%';
DELETE FROM quiz WHERE id_quiz LIKE 'test-%';
DELETE FROM utilisateur WHERE id_utilisateur LIKE 'test-%';

-- 2) Utilisateurs
INSERT INTO utilisateur (id_utilisateur, mail, prenom, nom, mdp, role, compte_actif, date_creation_utilisateur, last_activity) VALUES
  ('test-admin-1', 'admin@quizzeo.test', 'Admin', 'Test', '$2y$10$NVeNgowQnEDorZtPajH4u.PcLLmDzrzsW..q87CVZ6uskPglKtaBK', 'admin', 1, '2026-09-01 08:00:00', '2026-12-14 09:00:00'),
  ('test-ecole-1', 'lycee.dupont@quizzeo.test', NULL, 'Lycée Dupont', '$2y$10$NVeNgowQnEDorZtPajH4u.PcLLmDzrzsW..q87CVZ6uskPglKtaBK', 'ecole', 1, '2026-09-05 09:00:00', '2026-12-14 16:20:00'),
  ('test-ecole-2', 'college.martin@quizzeo.test', NULL, 'Collège Martin', '$2y$10$NVeNgowQnEDorZtPajH4u.PcLLmDzrzsW..q87CVZ6uskPglKtaBK', 'ecole', 1, '2026-09-07 10:15:00', '2026-12-10 14:30:00'),
  ('test-entreprise-1', 'techcorp@quizzeo.test', NULL, 'TechCorp', '$2y$10$NVeNgowQnEDorZtPajH4u.PcLLmDzrzsW..q87CVZ6uskPglKtaBK', 'entreprise', 1, '2026-09-12 11:00:00', '2026-12-13 11:05:00'),
  ('test-entreprise-2', 'batipro@quizzeo.test', NULL, 'BatiPro', '$2y$10$NVeNgowQnEDorZtPajH4u.PcLLmDzrzsW..q87CVZ6uskPglKtaBK', 'entreprise', 1, '2026-09-20 15:30:00', '2026-12-05 17:00:00'),
  ('test-user-1', 'camille.moreau@quizzeo.test', 'Camille', 'Moreau', '$2y$10$NVeNgowQnEDorZtPajH4u.PcLLmDzrzsW..q87CVZ6uskPglKtaBK', 'user', 1, '2026-10-01 14:00:00', '2026-12-14 18:45:00'),
  ('test-user-2', 'lucas.bernard@quizzeo.test', 'Lucas', 'Bernard', '$2y$10$NVeNgowQnEDorZtPajH4u.PcLLmDzrzsW..q87CVZ6uskPglKtaBK', 'user', 1, '2026-10-02 08:15:00', '2026-12-12 20:10:00'),
  ('test-user-3', 'sarah.petit@quizzeo.test', 'Sarah', 'Petit', '$2y$10$NVeNgowQnEDorZtPajH4u.PcLLmDzrzsW..q87CVZ6uskPglKtaBK', 'user', 1, '2026-10-08 17:40:00', '2026-12-11 12:00:00'),
  ('test-user-4', 'hugo.roux@quizzeo.test', 'Hugo', 'Roux', '$2y$10$NVeNgowQnEDorZtPajH4u.PcLLmDzrzsW..q87CVZ6uskPglKtaBK', 'user', 1, '2026-10-15 09:20:00', '2026-12-09 19:30:00'),
  ('test-user-5', 'emma.leroy@quizzeo.test', 'Emma', 'Leroy', '$2y$10$NVeNgowQnEDorZtPajH4u.PcLLmDzrzsW..q87CVZ6uskPglKtaBK', 'user', 0, '2026-10-20 13:10:00', '2026-11-05 10:00:00');

-- 3) Quiz
INSERT INTO quiz (id_quiz, titre_quiz, categorie, quiz_actif, etat_quiz, date_creation_quiz, id_utilisateur) VALUES
  ('test-quiz-culture-facile', 'Culture générale : niveau facile', 'Culture générale', 1, 'lance', '2026-10-05 10:00:00', 'test-ecole-1'),
  ('test-quiz-geo-france', 'Géographie de la France', 'Culture générale', 1, 'lance', '2026-10-12 14:00:00', 'test-ecole-1'),
  ('test-quiz-histoire', 'Histoire : les grandes dates', 'Culture générale', 1, 'termine', '2026-09-25 09:15:00', 'test-ecole-2'),
  ('test-quiz-anglais-brouillon', 'Anglais : vocabulaire de base (brouillon)', 'Langues', 1, 'en_ecriture', '2026-12-08 16:00:00', 'test-ecole-2'),
  ('test-quiz-html-css', 'Bases du web : HTML et CSS', 'Informatique', 1, 'lance', '2026-10-20 10:30:00', 'test-ecole-1'),
  ('test-quiz-php-sql', 'PHP et SQL : les fondamentaux', 'Informatique', 1, 'lance', '2026-11-03 11:00:00', 'test-ecole-1'),
  ('test-quiz-securite', 'Sécurité informatique en entreprise', 'Entreprise', 1, 'lance', '2026-11-10 08:30:00', 'test-entreprise-1'),
  ('test-quiz-accueil', 'Accueil des nouveaux collaborateurs', 'Entreprise', 0, 'termine', '2026-09-30 09:00:00', 'test-entreprise-2');

-- 4) Questions
INSERT INTO question (titre_question, index_question, points, id_quiz) VALUES
  ('Quelle est la capitale de l''Italie ?', 1, 1, 'test-quiz-culture-facile'),
  ('Combien de jours compte une année non bissextile ?', 2, 1, 'test-quiz-culture-facile'),
  ('Quelle planète est la plus proche du Soleil ?', 3, 1, 'test-quiz-culture-facile'),
  ('Quel est le plus grand océan de la Terre ?', 4, 1, 'test-quiz-culture-facile'),
  ('Qui a peint la Joconde ?', 5, 2, 'test-quiz-culture-facile'),
  ('Quel gaz les plantes absorbent-elles pour la photosynthèse ?', 6, 2, 'test-quiz-culture-facile');

INSERT INTO question (titre_question, index_question, points, id_quiz) VALUES
  ('Quel est le plus long fleuve de France ?', 1, 1, 'test-quiz-geo-france'),
  ('Quelle est la capitale de la région Occitanie ?', 2, 1, 'test-quiz-geo-france'),
  ('Dans quel massif se trouve le Mont Blanc ?', 3, 1, 'test-quiz-geo-france'),
  ('Combien de régions compte la France métropolitaine ?', 4, 2, 'test-quiz-geo-france'),
  ('Quelle mer borde le sud de la France ?', 5, 1, 'test-quiz-geo-france');

INSERT INTO question (titre_question, index_question, points, id_quiz) VALUES
  ('En quelle année a eu lieu la prise de la Bastille ?', 1, 1, 'test-quiz-histoire'),
  ('En quelle année la Seconde Guerre mondiale s''est-elle terminée en Europe ?', 2, 1, 'test-quiz-histoire'),
  ('En quelle année Neil Armstrong a-t-il marché sur la Lune ?', 3, 1, 'test-quiz-histoire'),
  ('En quelle année le mur de Berlin est-il tombé ?', 4, 2, 'test-quiz-histoire'),
  ('Qui fut le premier président de la Ve République ?', 5, 2, 'test-quiz-histoire');

INSERT INTO question (titre_question, index_question, points, id_quiz) VALUES
  ('Comment dit-on « maison » en anglais ?', 1, 1, 'test-quiz-anglais-brouillon'),
  ('Quel est le pluriel de « child » ?', 2, 1, 'test-quiz-anglais-brouillon'),
  ('Que signifie « to learn » ?', 3, 1, 'test-quiz-anglais-brouillon');

INSERT INTO question (titre_question, index_question, points, id_quiz) VALUES
  ('Quelle balise HTML définit un lien hypertexte ?', 1, 1, 'test-quiz-html-css'),
  ('Quelle balise représente le titre principal d''une page ?', 2, 1, 'test-quiz-html-css'),
  ('Que signifie CSS ?', 3, 1, 'test-quiz-html-css'),
  ('Quelle propriété CSS change la couleur du texte ?', 4, 1, 'test-quiz-html-css'),
  ('Quel attribut donne le texte alternatif d''une image ?', 5, 2, 'test-quiz-html-css'),
  ('Parmi ces balises, lesquelles servent à faire une liste ? (plusieurs réponses)', 6, 2, 'test-quiz-html-css');

INSERT INTO question (titre_question, index_question, points, id_quiz) VALUES
  ('Quel symbole commence le nom d''une variable en PHP ?', 1, 1, 'test-quiz-php-sql'),
  ('Quelle commande SQL permet de lire des données ?', 2, 1, 'test-quiz-php-sql'),
  ('Quelle commande SQL ajoute une ligne dans une table ?', 3, 1, 'test-quiz-php-sql'),
  ('Quelle clause SQL filtre les lignes retournées ?', 4, 1, 'test-quiz-php-sql'),
  ('Quelle fonction PHP permet de hacher un mot de passe ?', 5, 2, 'test-quiz-php-sql'),
  ('Explique en une phrase la différence entre une clé primaire et une clé étrangère.', 6, 3, 'test-quiz-php-sql');

INSERT INTO question (titre_question, index_question, points, id_quiz) VALUES
  ('Quel mot de passe est le plus sûr ?', 1, 1, 'test-quiz-securite'),
  ('Que signifie « phishing » en français ?', 2, 1, 'test-quiz-securite'),
  ('Vous recevez un e-mail suspect avec un lien inattendu. Que faites-vous ?', 3, 2, 'test-quiz-securite'),
  ('Vous trouvez une clé USB sur le parking. Que faites-vous ?', 4, 1, 'test-quiz-securite'),
  ('Quelles pratiques protègent un compte ? (plusieurs réponses)', 5, 2, 'test-quiz-securite'),
  ('Décris une bonne pratique de sécurité que tu appliques au travail.', 6, 3, 'test-quiz-securite');

INSERT INTO question (titre_question, index_question, points, id_quiz) VALUES
  ('À quel service s''adresser pour une question sur son contrat ?', 1, 1, 'test-quiz-accueil'),
  ('Que faire en cas d''incendie ?', 2, 2, 'test-quiz-accueil'),
  ('Que signifie l''acronyme CSE ?', 3, 1, 'test-quiz-accueil');

-- 5) Réponses (type_reponse 0 = QCM, 1 = libre)
-- Culture générale : niveau facile
INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'Rome', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 1
UNION ALL
SELECT 2, 'Milan', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 1
UNION ALL
SELECT 3, 'Naples', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 1
UNION ALL
SELECT 4, 'Venise', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 1;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, '365', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 2
UNION ALL
SELECT 2, '364', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 2
UNION ALL
SELECT 3, '366', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 2
UNION ALL
SELECT 4, '360', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 2;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'Mercure', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 3
UNION ALL
SELECT 2, 'Vénus', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 3
UNION ALL
SELECT 3, 'Mars', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 3
UNION ALL
SELECT 4, 'Jupiter', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 3;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'L''océan Pacifique', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 4
UNION ALL
SELECT 2, 'L''océan Atlantique', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 4
UNION ALL
SELECT 3, 'L''océan Indien', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 4
UNION ALL
SELECT 4, 'L''océan Arctique', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 4;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'Léonard de Vinci', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 5
UNION ALL
SELECT 2, 'Michel-Ange', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 5
UNION ALL
SELECT 3, 'Claude Monet', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 5
UNION ALL
SELECT 4, 'Pablo Picasso', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 5;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'Le dioxyde de carbone', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 6
UNION ALL
SELECT 2, 'L''oxygène', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 6
UNION ALL
SELECT 3, 'L''azote', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 6
UNION ALL
SELECT 4, 'L''hélium', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-culture-facile' AND index_question = 6;

-- Géographie de la France
INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'La Loire', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-geo-france' AND index_question = 1
UNION ALL
SELECT 2, 'La Seine', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-geo-france' AND index_question = 1
UNION ALL
SELECT 3, 'Le Rhône', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-geo-france' AND index_question = 1
UNION ALL
SELECT 4, 'La Garonne', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-geo-france' AND index_question = 1;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'Toulouse', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-geo-france' AND index_question = 2
UNION ALL
SELECT 2, 'Montpellier', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-geo-france' AND index_question = 2
UNION ALL
SELECT 3, 'Perpignan', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-geo-france' AND index_question = 2
UNION ALL
SELECT 4, 'Nîmes', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-geo-france' AND index_question = 2;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'Les Alpes', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-geo-france' AND index_question = 3
UNION ALL
SELECT 2, 'Les Pyrénées', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-geo-france' AND index_question = 3
UNION ALL
SELECT 3, 'Le Jura', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-geo-france' AND index_question = 3
UNION ALL
SELECT 4, 'Les Vosges', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-geo-france' AND index_question = 3;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, '13', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-geo-france' AND index_question = 4
UNION ALL
SELECT 2, '12', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-geo-france' AND index_question = 4
UNION ALL
SELECT 3, '18', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-geo-france' AND index_question = 4
UNION ALL
SELECT 4, '22', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-geo-france' AND index_question = 4;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'La Méditerranée', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-geo-france' AND index_question = 5
UNION ALL
SELECT 2, 'La Manche', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-geo-france' AND index_question = 5
UNION ALL
SELECT 3, 'La mer du Nord', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-geo-france' AND index_question = 5
UNION ALL
SELECT 4, 'La mer Baltique', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-geo-france' AND index_question = 5;

-- Histoire : les grandes dates
INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, '1789', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-histoire' AND index_question = 1
UNION ALL
SELECT 2, '1492', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-histoire' AND index_question = 1
UNION ALL
SELECT 3, '1815', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-histoire' AND index_question = 1
UNION ALL
SELECT 4, '1914', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-histoire' AND index_question = 1;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, '1945', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-histoire' AND index_question = 2
UNION ALL
SELECT 2, '1939', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-histoire' AND index_question = 2
UNION ALL
SELECT 3, '1918', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-histoire' AND index_question = 2
UNION ALL
SELECT 4, '1950', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-histoire' AND index_question = 2;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, '1969', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-histoire' AND index_question = 3
UNION ALL
SELECT 2, '1957', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-histoire' AND index_question = 3
UNION ALL
SELECT 3, '1975', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-histoire' AND index_question = 3
UNION ALL
SELECT 4, '1981', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-histoire' AND index_question = 3;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, '1989', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-histoire' AND index_question = 4
UNION ALL
SELECT 2, '1961', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-histoire' AND index_question = 4
UNION ALL
SELECT 3, '1991', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-histoire' AND index_question = 4
UNION ALL
SELECT 4, '1979', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-histoire' AND index_question = 4;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'Charles de Gaulle', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-histoire' AND index_question = 5
UNION ALL
SELECT 2, 'Georges Pompidou', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-histoire' AND index_question = 5
UNION ALL
SELECT 3, 'François Mitterrand', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-histoire' AND index_question = 5
UNION ALL
SELECT 4, 'Valéry Giscard d''Estaing', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-histoire' AND index_question = 5;

-- Anglais : vocabulaire de base (brouillon)
INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'House', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-anglais-brouillon' AND index_question = 1
UNION ALL
SELECT 2, 'Horse', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-anglais-brouillon' AND index_question = 1
UNION ALL
SELECT 3, 'Home run', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-anglais-brouillon' AND index_question = 1
UNION ALL
SELECT 4, 'Hose', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-anglais-brouillon' AND index_question = 1;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'Children', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-anglais-brouillon' AND index_question = 2
UNION ALL
SELECT 2, 'Childs', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-anglais-brouillon' AND index_question = 2
UNION ALL
SELECT 3, 'Childes', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-anglais-brouillon' AND index_question = 2
UNION ALL
SELECT 4, 'Childrens', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-anglais-brouillon' AND index_question = 2;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'Apprendre', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-anglais-brouillon' AND index_question = 3
UNION ALL
SELECT 2, 'Enseigner', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-anglais-brouillon' AND index_question = 3
UNION ALL
SELECT 3, 'Lire', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-anglais-brouillon' AND index_question = 3
UNION ALL
SELECT 4, 'Écrire', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-anglais-brouillon' AND index_question = 3;

-- Bases du web : HTML et CSS
INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, '<a>', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 1
UNION ALL
SELECT 2, '<link>', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 1
UNION ALL
SELECT 3, '<href>', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 1
UNION ALL
SELECT 4, '<url>', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 1;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, '<h1>', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 2
UNION ALL
SELECT 2, '<title>', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 2
UNION ALL
SELECT 3, '<header>', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 2
UNION ALL
SELECT 4, '<head>', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 2;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'Cascading Style Sheets', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 3
UNION ALL
SELECT 2, 'Computer Style System', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 3
UNION ALL
SELECT 3, 'Creative Style Syntax', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 3
UNION ALL
SELECT 4, 'Coded Server Style', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 3;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'color', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 4
UNION ALL
SELECT 2, 'text-style', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 4
UNION ALL
SELECT 3, 'font-paint', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 4
UNION ALL
SELECT 4, 'background', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 4;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'alt', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 5
UNION ALL
SELECT 2, 'title', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 5
UNION ALL
SELECT 3, 'src', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 5
UNION ALL
SELECT 4, 'name', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 5;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, '<ul>', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 6
UNION ALL
SELECT 2, '<ol>', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 6
UNION ALL
SELECT 3, '<div>', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 6
UNION ALL
SELECT 4, '<p>', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-html-css' AND index_question = 6;

-- PHP et SQL : les fondamentaux
INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, '$', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-php-sql' AND index_question = 1
UNION ALL
SELECT 2, '@', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-php-sql' AND index_question = 1
UNION ALL
SELECT 3, '#', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-php-sql' AND index_question = 1
UNION ALL
SELECT 4, '&', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-php-sql' AND index_question = 1;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'SELECT', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-php-sql' AND index_question = 2
UNION ALL
SELECT 2, 'INSERT', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-php-sql' AND index_question = 2
UNION ALL
SELECT 3, 'UPDATE', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-php-sql' AND index_question = 2
UNION ALL
SELECT 4, 'DROP', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-php-sql' AND index_question = 2;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'INSERT INTO', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-php-sql' AND index_question = 3
UNION ALL
SELECT 2, 'ADD ROW', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-php-sql' AND index_question = 3
UNION ALL
SELECT 3, 'PUT', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-php-sql' AND index_question = 3
UNION ALL
SELECT 4, 'APPEND', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-php-sql' AND index_question = 3;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'WHERE', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-php-sql' AND index_question = 4
UNION ALL
SELECT 2, 'ORDER BY', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-php-sql' AND index_question = 4
UNION ALL
SELECT 3, 'GROUP', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-php-sql' AND index_question = 4
UNION ALL
SELECT 4, 'LIMIT', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-php-sql' AND index_question = 4;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'password_hash()', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-php-sql' AND index_question = 5
UNION ALL
SELECT 2, 'md5_pass()', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-php-sql' AND index_question = 5
UNION ALL
SELECT 3, 'hash_pwd()', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-php-sql' AND index_question = 5
UNION ALL
SELECT 4, 'crypt_text()', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-php-sql' AND index_question = 5;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'Réponse libre', 0, 1, id_question FROM question WHERE id_quiz = 'test-quiz-php-sql' AND index_question = 6;

-- Sécurité informatique en entreprise
INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'Une longue phrase de passe unique', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-securite' AND index_question = 1
UNION ALL
SELECT 2, '123456', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-securite' AND index_question = 1
UNION ALL
SELECT 3, 'Sa date de naissance', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-securite' AND index_question = 1
UNION ALL
SELECT 4, 'Le nom de son chat', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-securite' AND index_question = 1;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'Hameçonnage', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-securite' AND index_question = 2
UNION ALL
SELECT 2, 'Piratage matériel', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-securite' AND index_question = 2
UNION ALL
SELECT 3, 'Sauvegarde', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-securite' AND index_question = 2
UNION ALL
SELECT 4, 'Chiffrement', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-securite' AND index_question = 2;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'Je ne clique pas et je le signale au service informatique', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-securite' AND index_question = 3
UNION ALL
SELECT 2, 'Je clique pour vérifier', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-securite' AND index_question = 3
UNION ALL
SELECT 3, 'Je le transfère à tous mes collègues', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-securite' AND index_question = 3
UNION ALL
SELECT 4, 'Je réponds à l''expéditeur', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-securite' AND index_question = 3;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'Je la remets au service informatique sans la brancher', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-securite' AND index_question = 4
UNION ALL
SELECT 2, 'Je la branche pour voir son contenu', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-securite' AND index_question = 4
UNION ALL
SELECT 3, 'Je la garde', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-securite' AND index_question = 4
UNION ALL
SELECT 4, 'Je la branche sur un PC personnel', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-securite' AND index_question = 4;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'L''authentification à deux facteurs', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-securite' AND index_question = 5
UNION ALL
SELECT 2, 'Un gestionnaire de mots de passe', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-securite' AND index_question = 5
UNION ALL
SELECT 3, 'Réutiliser le même mot de passe partout', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-securite' AND index_question = 5
UNION ALL
SELECT 4, 'Partager son mot de passe avec un collègue', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-securite' AND index_question = 5;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'Réponse libre', 0, 1, id_question FROM question WHERE id_quiz = 'test-quiz-securite' AND index_question = 6;

-- Accueil des nouveaux collaborateurs
INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'Les ressources humaines', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-accueil' AND index_question = 1
UNION ALL
SELECT 2, 'La comptabilité', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-accueil' AND index_question = 1
UNION ALL
SELECT 3, 'Le service technique', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-accueil' AND index_question = 1
UNION ALL
SELECT 4, 'L''accueil', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-accueil' AND index_question = 1;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'Évacuer en suivant les consignes et le plan d''évacuation', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-accueil' AND index_question = 2
UNION ALL
SELECT 2, 'Prendre l''ascenseur', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-accueil' AND index_question = 2
UNION ALL
SELECT 3, 'Rester à son poste', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-accueil' AND index_question = 2
UNION ALL
SELECT 4, 'Ouvrir les fenêtres', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-accueil' AND index_question = 2;

INSERT INTO reponse (index_reponse, titre_reponse, bonne_reponse, type_reponse, id_question)
SELECT 1, 'Comité social et économique', 1, 0, id_question FROM question WHERE id_quiz = 'test-quiz-accueil' AND index_question = 3
UNION ALL
SELECT 2, 'Centre de services des employés', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-accueil' AND index_question = 3
UNION ALL
SELECT 3, 'Conseil de sécurité d''entreprise', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-accueil' AND index_question = 3
UNION ALL
SELECT 4, 'Contrat de service exceptionnel', 0, 0, id_question FROM question WHERE id_quiz = 'test-quiz-accueil' AND index_question = 3;

-- 6) Réponses données par les utilisateurs (repondre)
INSERT INTO repondre (id_utilisateur, id_reponse, date_reponse, reponse_libre)
SELECT 'test-user-1', r.id_reponse, '2026-10-07 12:57:14', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 1 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-10-07 12:58:53', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 2 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-10-07 13:00:29', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 3 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-10-07 13:02:00', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 4 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-10-07 13:03:37', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 5 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-10-07 13:04:37', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 6 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-13 18:01:31', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 1 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-13 18:02:44', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 2 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-13 18:04:06', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 3 AND r.index_reponse = 3
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-13 18:05:30', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 4 AND r.index_reponse = 4
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-13 18:07:10', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 5 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-13 18:08:31', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 6 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-16 15:30:09', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 1 AND r.index_reponse = 4
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-16 15:31:45', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 2 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-16 15:33:08', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 3 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-16 15:34:35', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 4 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-16 15:36:12', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 5 AND r.index_reponse = 2
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-16 15:37:39', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 6 AND r.index_reponse = 4
UNION ALL
SELECT 'test-user-5', r.id_reponse, '2026-10-19 17:59:33', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 1 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-5', r.id_reponse, '2026-10-19 18:00:59', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 2 AND r.index_reponse = 3
UNION ALL
SELECT 'test-user-5', r.id_reponse, '2026-10-19 18:02:31', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 3 AND r.index_reponse = 2
UNION ALL
SELECT 'test-user-5', r.id_reponse, '2026-10-19 18:04:07', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 4 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-5', r.id_reponse, '2026-10-19 18:05:15', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 5 AND r.index_reponse = 4
UNION ALL
SELECT 'test-user-5', r.id_reponse, '2026-10-19 18:06:48', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-culture-facile' AND qu.index_question = 6 AND r.index_reponse = 2
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-10-14 21:31:09', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-geo-france' AND qu.index_question = 1 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-10-14 21:32:23', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-geo-france' AND qu.index_question = 2 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-10-14 21:33:30', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-geo-france' AND qu.index_question = 3 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-10-14 21:34:59', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-geo-france' AND qu.index_question = 4 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-10-14 21:36:33', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-geo-france' AND qu.index_question = 5 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-10-17 19:36:32', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-geo-france' AND qu.index_question = 1 AND r.index_reponse = 3
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-10-17 19:37:59', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-geo-france' AND qu.index_question = 2 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-10-17 19:39:16', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-geo-france' AND qu.index_question = 3 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-10-17 19:40:25', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-geo-france' AND qu.index_question = 4 AND r.index_reponse = 4
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-10-17 19:41:54', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-geo-france' AND qu.index_question = 5 AND r.index_reponse = 3
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-20 18:17:31', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-geo-france' AND qu.index_question = 1 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-20 18:19:02', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-geo-france' AND qu.index_question = 2 AND r.index_reponse = 4
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-20 18:20:04', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-geo-france' AND qu.index_question = 3 AND r.index_reponse = 3
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-20 18:21:33', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-geo-france' AND qu.index_question = 4 AND r.index_reponse = 2
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-20 18:23:01', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-geo-france' AND qu.index_question = 5 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-23 19:29:11', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-geo-france' AND qu.index_question = 1 AND r.index_reponse = 4
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-23 19:30:41', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-geo-france' AND qu.index_question = 2 AND r.index_reponse = 4
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-23 19:31:58', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-geo-france' AND qu.index_question = 3 AND r.index_reponse = 3
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-23 19:33:04', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-geo-france' AND qu.index_question = 4 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-23 19:34:30', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-geo-france' AND qu.index_question = 5 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-09-27 11:16:28', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-histoire' AND qu.index_question = 1 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-09-27 11:17:33', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-histoire' AND qu.index_question = 2 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-09-27 11:18:45', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-histoire' AND qu.index_question = 3 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-09-27 11:20:24', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-histoire' AND qu.index_question = 4 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-09-27 11:21:58', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-histoire' AND qu.index_question = 5 AND r.index_reponse = 4
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-09-30 15:25:00', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-histoire' AND qu.index_question = 1 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-09-30 15:26:37', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-histoire' AND qu.index_question = 2 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-09-30 15:28:08', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-histoire' AND qu.index_question = 3 AND r.index_reponse = 2
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-09-30 15:29:42', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-histoire' AND qu.index_question = 4 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-09-30 15:31:19', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-histoire' AND qu.index_question = 5 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-03 14:21:26', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-histoire' AND qu.index_question = 1 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-03 14:22:34', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-histoire' AND qu.index_question = 2 AND r.index_reponse = 4
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-03 14:23:53', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-histoire' AND qu.index_question = 3 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-03 14:25:17', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-histoire' AND qu.index_question = 4 AND r.index_reponse = 4
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-03 14:26:29', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-histoire' AND qu.index_question = 5 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-06 17:12:04', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-histoire' AND qu.index_question = 1 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-06 17:13:26', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-histoire' AND qu.index_question = 2 AND r.index_reponse = 2
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-06 17:14:27', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-histoire' AND qu.index_question = 3 AND r.index_reponse = 3
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-06 17:15:46', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-histoire' AND qu.index_question = 4 AND r.index_reponse = 2
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-06 17:17:17', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-histoire' AND qu.index_question = 5 AND r.index_reponse = 4
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-10-22 13:40:37', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 1 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-10-22 13:42:04', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 2 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-10-22 13:43:33', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 3 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-10-22 13:44:37', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 4 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-10-22 13:45:39', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 5 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-10-22 13:46:50', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 6 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-10-22 13:46:50', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 6 AND r.index_reponse = 2
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-10-25 11:59:12', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 1 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-10-25 12:00:13', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 2 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-10-25 12:01:46', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 3 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-10-25 12:03:19', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 4 AND r.index_reponse = 2
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-10-25 12:04:29', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 5 AND r.index_reponse = 2
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-10-25 12:05:53', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 6 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-10-25 12:05:53', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 6 AND r.index_reponse = 2
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-28 12:55:19', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 1 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-28 12:56:30', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 2 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-28 12:58:01', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 3 AND r.index_reponse = 3
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-28 12:59:19', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 4 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-28 13:00:39', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 5 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-28 13:02:07', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 6 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-28 13:02:07', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 6 AND r.index_reponse = 2
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-31 16:23:06', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 1 AND r.index_reponse = 2
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-31 16:24:06', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 2 AND r.index_reponse = 3
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-31 16:25:27', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 3 AND r.index_reponse = 4
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-31 16:26:38', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 4 AND r.index_reponse = 3
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-31 16:27:48', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 5 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-31 16:29:24', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-html-css' AND qu.index_question = 6 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-11-05 16:36:36', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-php-sql' AND qu.index_question = 1 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-11-05 16:38:12', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-php-sql' AND qu.index_question = 2 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-11-05 16:39:29', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-php-sql' AND qu.index_question = 3 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-11-05 16:40:37', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-php-sql' AND qu.index_question = 4 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-11-05 16:41:53', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-php-sql' AND qu.index_question = 5 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-11-05 16:43:20', 'Je verrouille mon poste quand je m''absente et j''utilise un mot de passe différent par service.' FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-php-sql' AND qu.index_question = 6 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-11-14 14:42:40', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-php-sql' AND qu.index_question = 1 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-11-14 14:44:00', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-php-sql' AND qu.index_question = 2 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-11-14 14:45:04', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-php-sql' AND qu.index_question = 3 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-11-14 14:46:24', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-php-sql' AND qu.index_question = 4 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-11-14 14:47:40', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-php-sql' AND qu.index_question = 5 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-11-14 14:49:06', 'La clé étrangère sert à relier deux tables entre elles.' FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-php-sql' AND qu.index_question = 6 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-11-12 09:34:06', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 1 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-11-12 09:35:25', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 2 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-11-12 09:37:00', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 3 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-11-12 09:38:22', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 4 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-11-12 09:39:51', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 5 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-11-12 09:39:51', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 5 AND r.index_reponse = 2
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-11-12 09:41:30', 'La clé primaire identifie une ligne de façon unique, la clé étrangère pointe vers la clé primaire d''une autre table.' FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 6 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-11-15 15:09:13', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 1 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-11-15 15:10:40', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 2 AND r.index_reponse = 2
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-11-15 15:12:03', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 3 AND r.index_reponse = 4
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-11-15 15:13:19', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 4 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-11-15 15:14:41', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 5 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-11-15 15:14:41', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 5 AND r.index_reponse = 2
UNION ALL
SELECT 'test-user-2', r.id_reponse, '2026-11-15 15:16:08', 'La clé primaire identifie une ligne de façon unique, la clé étrangère pointe vers la clé primaire d''une autre table.' FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 6 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-11-18 14:49:07', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 1 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-11-18 14:50:33', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 2 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-11-18 14:51:34', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 3 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-11-18 14:52:55', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 4 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-11-18 14:53:58', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 5 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-11-18 14:53:58', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 5 AND r.index_reponse = 2
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-11-18 14:55:05', 'Je verrouille mon poste quand je m''absente et j''utilise un mot de passe différent par service.' FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 6 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-11-21 10:33:08', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 1 AND r.index_reponse = 4
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-11-21 10:34:27', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 2 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-11-21 10:36:04', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 3 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-11-21 10:37:30', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 4 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-11-21 10:38:45', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 5 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-11-21 10:39:59', 'Je verrouille mon poste quand je m''absente et j''utilise un mot de passe différent par service.' FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-securite' AND qu.index_question = 6 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-10-02 10:43:34', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-accueil' AND qu.index_question = 1 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-10-02 10:44:59', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-accueil' AND qu.index_question = 2 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-1', r.id_reponse, '2026-10-02 10:46:08', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-accueil' AND qu.index_question = 3 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-08 16:17:20', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-accueil' AND qu.index_question = 1 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-08 16:19:00', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-accueil' AND qu.index_question = 2 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-3', r.id_reponse, '2026-10-08 16:20:11', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-accueil' AND qu.index_question = 3 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-11 14:22:40', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-accueil' AND qu.index_question = 1 AND r.index_reponse = 4
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-11 14:24:00', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-accueil' AND qu.index_question = 2 AND r.index_reponse = 1
UNION ALL
SELECT 'test-user-4', r.id_reponse, '2026-10-11 14:25:00', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-accueil' AND qu.index_question = 3 AND r.index_reponse = 2
UNION ALL
SELECT 'test-user-5', r.id_reponse, '2026-10-14 13:44:32', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-accueil' AND qu.index_question = 1 AND r.index_reponse = 4
UNION ALL
SELECT 'test-user-5', r.id_reponse, '2026-10-14 13:45:57', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-accueil' AND qu.index_question = 2 AND r.index_reponse = 3
UNION ALL
SELECT 'test-user-5', r.id_reponse, '2026-10-14 13:47:11', NULL FROM reponse r JOIN question qu ON qu.id_question = r.id_question WHERE qu.id_quiz = 'test-quiz-accueil' AND qu.index_question = 3 AND r.index_reponse = 3;
