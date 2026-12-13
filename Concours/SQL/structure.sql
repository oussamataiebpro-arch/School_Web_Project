-- Tables et données. Sélectionner la base avant d'importer ce fichier.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS question (
    id INT AUTO_INCREMENT PRIMARY KEY,
    texte VARCHAR(255) NOT NULL,
    reponse_correcte ENUM('OUI', 'NON') NOT NULL,
    points INT NOT NULL CHECK (points >= 10 AND points <= 100)
) DEFAULT CHARSET = utf8mb4;

INSERT INTO question (texte, reponse_correcte, points) VALUES
('Le langage HTML permet de structurer une page web.', 'OUI', 10),
('CSS est utilisé pour gérer le style d’une page web.', 'OUI', 10),
('PHP est exécuté directement dans le navigateur.', 'NON', 30),
('MySQL est un système de gestion de base de données.', 'OUI', 20),
('Une clé primaire permet d’identifier une ligne de manière unique.', 'OUI', 30),
('JavaScript ne peut jamais être utilisé côté serveur.', 'NON', 40),
('La balise <img> permet d’afficher une image.', 'OUI', 10),
('Une requête SELECT permet de supprimer des données.', 'NON', 20),
('La fonction SQL RAND() retourne une valeur aléatoire.', 'OUI', 30),
('Un mot de passe doit être stocké en clair dans une base de données.', 'NON', 100);

CREATE TABLE IF NOT EXISTS joueur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pseudo VARCHAR(50) NOT NULL UNIQUE,
    code CHAR(6) NOT NULL,
    CHECK (code REGEXP '^[A-Z0-9]{6}$')
) DEFAULT CHARSET = utf8mb4;

INSERT INTO joueur (pseudo, code) VALUES
('Wijdane', 'WIJ123'),
('Yassine', 'YAS456'),
('Anjali', 'ANJ789'),
('Sarah', 'SAR345'),
('Mohamed', 'MOH678');

CREATE TABLE IF NOT EXISTS partie (
    id INT AUTO_INCREMENT PRIMARY KEY,
    joueur_id INT NOT NULL,
    score INT NOT NULL,
    FOREIGN KEY (joueur_id) REFERENCES joueur(id)
);

INSERT INTO partie (joueur_id, score) VALUES
(1, 80), (1, 90),
(2, 70), (2, 150),
(3, 60), (3, 110),
(4, 50), (4, 120),
(5, 40), (5, 130);
