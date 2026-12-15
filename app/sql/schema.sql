CREATE TABLE utilisateur(
   id_utilisateur VARCHAR(50) ,
   mail VARCHAR(255)  NOT NULL,
   prenom VARCHAR(50) ,
   nom VARCHAR(50)  NOT NULL,
   mdp VARCHAR(255)  NOT NULL,
   role VARCHAR(50)  NOT NULL,
   compte_actif BOOLEAN NOT NULL,
   date_creation_utilisateur DATETIME NOT NULL,
   last_activity DATETIME NOT NULL,
   PRIMARY KEY(id_utilisateur),
   UNIQUE(mail)
);

CREATE TABLE quiz(
   id_quiz VARCHAR(50) ,
   titre_quiz VARCHAR(255)  NOT NULL,
   categorie VARCHAR(50) ,
   quiz_actif BOOLEAN NOT NULL,
   etat_quiz VARCHAR(50)  NOT NULL,
   date_creation_quiz DATETIME NOT NULL,
   id_utilisateur VARCHAR(50)  NOT NULL,
   PRIMARY KEY(id_quiz),
   FOREIGN KEY(id_utilisateur) REFERENCES utilisateur(id_utilisateur)
);

CREATE TABLE question(
   id_question INT AUTO_INCREMENT,
   titre_question VARCHAR(255)  NOT NULL,
   index_question INT NOT NULL,
   points INT NOT NULL,
   id_quiz VARCHAR(50)  NOT NULL,
   PRIMARY KEY(id_question),
   FOREIGN KEY(id_quiz) REFERENCES quiz(id_quiz)
);

CREATE TABLE reponse(
   id_reponse INT AUTO_INCREMENT,
   index_reponse INT NOT NULL,
   titre_reponse VARCHAR(255)  NOT NULL,
   bonne_reponse BOOLEAN NOT NULL,
   type_reponse INT NOT NULL,
   id_question INT NOT NULL,
   PRIMARY KEY(id_reponse),
   FOREIGN KEY(id_question) REFERENCES question(id_question)
);

CREATE TABLE repondre(
   id_utilisateur VARCHAR(50) ,
   id_reponse INT,
   date_reponse DATETIME NOT NULL,
   reponse_libre VARCHAR(1500) ,
   PRIMARY KEY(id_utilisateur, id_reponse),
   FOREIGN KEY(id_utilisateur) REFERENCES utilisateur(id_utilisateur),
   FOREIGN KEY(id_reponse) REFERENCES reponse(id_reponse)
);
