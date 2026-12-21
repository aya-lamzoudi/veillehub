
DROP DATABASE IF EXISTS veillehub;

CREATE DATABASE veillehub;

USE veillehub;

-- TABLE FORMATEURS
CREATE TABLE formateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_prenom VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE
);

-- TABLE SUJETS
CREATE TABLE sujets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    categorie VARCHAR(20) NOT NULL
        CHECK (categorie IN ('front', 'back', 'bdd', 'outils', 'soft_skills')),
    difficulte INT NOT NULL
        CHECK (difficulte IN (1, 2, 3)),
    description TEXT,
    date_creation DATE DEFAULT (CURRENT_DATE),
    formateur_id INT NOT NULL,

    FOREIGN KEY (formateur_id)
        REFERENCES formateurs(id)
);

-- TABLE APPRENANTS
CREATE TABLE apprenants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    classe VARCHAR(20) DEFAULT 'A1'
);

-- TABLE PRESENTATIONS
CREATE TABLE presentations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    apprenant_id INT NOT NULL,
    sujet_id INT NOT NULL,
    date_presentation DATE NOT NULL,
    note DECIMAL(4,2) DEFAULT NULL
        CHECK (note >= 0 AND note <= 20),
    feedback TEXT,

    FOREIGN KEY (apprenant_id)
        REFERENCES apprenants(id)
        ON DELETE CASCADE,

    FOREIGN KEY (sujet_id)
        REFERENCES sujets(id)
        ON DELETE RESTRICT,

    UNIQUE (apprenant_id, sujet_id)
);




























-- DROP DATABASE IF EXISTS veillehub;

-- CREATE DATABASE veillehub;

-- USE veillehub;

-- CREATE TABLE formateurs(
--     id INT AUTO_INCREMENT PRIMARY KEY,
--     nom_prenom VARCHAR(100) NOT NULL,
--     email VARCHAR(50) NOT NULL UNIQUE 
-- );

-- CREATE TABLE sujets(
--     id AUTO_INCREMENT PRIMARY KEY ,
--     title  VARCHAR(50) NOT NULL,
--     categorie VARCHAR(20) CHECK IN("front","back","bdd","outils","soft_skills"),
--     difficulte INT CHECK IN (1,2,3) ,
--     description TEXT,
--     date_creation DATE DEFAULT (CURRENT_DATE),
--     formateur_id INT NOT NULL,
--     FOREIGN KEY (formateur_id) REFERENCES formateurs (id) 
     

-- );
-- CREATE TABLE apprenants(
--     id INT AUTO_INCREMENT PRIMARY KEY,
--     username VARCHAR(100) NOT NULL,
--     email VARCHAR(50) NOT NULL UNIQUE ,
--     class VARCHAR(20) DEFAULT ("A1")

-- );
-- CREATE TABLE  presentations(
--      id INT AUTO_INCREMENT PRIMARY KEY,
--      apprenant_id INT NOT NULL,
--      sujet_id INT NOT NULL,
--      date_presentation DATE NOT NULL,
--      note INT CHECK (note>=0 AND note<=20) ,
--      feedback TEXT,
--      FOREIGN KEY (apprenant_id) REFERENCES apprenants (id),
--      FOREIGN KEY (sujet_id) REFERENCES sujets (id),

-- );

