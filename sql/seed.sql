
USE veillehub;

-- INSERTION DES FORMATEURS (3)


INSERT INTO formateurs (nom_prenom, email) VALUES
('Hicham Rguina', 'hicham.rguina@youcode.ma'),
('Sara Amrani', 'sara.amrani@youcode.ma'),
('Youssef El Fassi', 'youssef.elfassi@youcode.ma');


-- INSERTION DES SUJETS (10)

INSERT INTO sujets (titre, categorie, difficulte, description, formateur_id) VALUES
('HTML et CSS', 'front', 1, 'Les bases du développement web', 1),
('JavaScript', 'front', 2, 'Les fondamentaux JavaScript', 1),
('PHP', 'back', 2, 'Introduction au PHP', 2),
('PDO et MySQL', 'bdd', 3, 'Connexion PHP avec MySQL', 2),
('Git et GitHub', 'outils', 1, 'Gestion de versions', 3),
('Docker', 'outils', 3, 'Conteneurisation des applications', 3),
('SQL JOIN', 'bdd', 2, 'Les jointures SQL', 2),
('Laravel', 'back', 3, 'Framework PHP Laravel', 1),
('Soft Skills', 'soft_skills', 1, 'Communication et travail en équipe', 3),
('Cybersécurité', 'outils', 3, 'Introduction à la cybersécurité', 2);


-- INSERTION DES APPRENANTS (12)

INSERT INTO apprenants (username, email, classe) VALUES
('Aya Lamzoudi', 'aya.lamzoudi@example.com', 'A1'),
('Amine El Idrissi', 'amine.idrissi@example.com', 'A1'),
('Salma Benali', 'salma.benali@example.com', 'A1'),
('Omar Alaoui', 'omar.alaoui@example.com', 'A1'),
('Imane Tazi', 'imane.tazi@example.com', 'A2'),
('Yassine Fathi', 'yassine.fathi@example.com', 'A1'),
('Nour El Amrani', 'nour.amrani@example.com', 'A2'),
('Mehdi Saidi', 'mehdi.saidi@example.com', 'A2'),
('Hiba Mansouri', 'hiba.mansouri@example.com', 'A1'),
('Anas Berrada', 'anas.berrada@example.com', 'A1'),
('Lina Chraibi', 'lina.chraibi@example.com', 'A2'),
('Adam Naciri', 'adam.naciri@example.com', 'A1');


-- INSERTION DES PRESENTATIONS (15)
-- 3 présentations non notées

INSERT INTO presentations
(apprenant_id, sujet_id, date_presentation, note, feedback) VALUES

(24, 1, '2026-12-15', 18, 'Très bonne présentation'),
(23, 2, '2026-12-16', 16, 'Bon travail'),
(13, 3, '2026-12-16', 14, 'Peut mieux expliquer'),
(14, 4, '2026-12-17', 19, 'Excellent travail'),
(15, 5, '2026-12-17', 17, 'Bonne maîtrise du sujet'),

(16, 6, '2026-12-18', NULL, NULL),
(17, 7, '2026-12-18', 15, 'Présentation claire'),
(18, 8, '2026-12-19', NULL, NULL),
(19, 1, '2026-12-19', 13, 'Bon effort'),

(20, 2, '2026-12-20', 20, 'Excellent'),
(21, 3, '2026-12-20', 16, 'Bonne progression'),
(22, 4, '2026-12-21', NULL, NULL),
(13, 5, '2026-12-21', 18, 'Très bien'),
(14, 6, '2026-12-21', 12, 'À améliorer'),
(15, 7, '2026-12-21', 17, 'Bon travail');
