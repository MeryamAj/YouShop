-- Active: 1797872208340@@127.0.0.1@3306@shop
CREATE DATABASE IF NOT EXISTS shop;
USE shop;

CREATE TABLE IF NOT EXISTS categorie(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL

);
ALTER TABLE categorie DROP COLUMN prix;
ALTER TABLE categorie DROP COLUMN quantite;
ALTER TABLE categorie DROP COLUMN imagee;
ALTER TABLE categorie DROP COLUMN descriptione;
CREATE TABLE IF NOT EXISTS produite(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prix INT NOT NULL,
    quantite INT NOT NULL,
    imagee VARCHAR(100) NOT NULL,
    descriptione VARCHAR(100) NOT NULL,
    categorie_id INT NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)

);
CREATE TABLE IF NOT EXISTS tag(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);
CREATE TABLE IF NOT EXISTS produit_tag(
    produit_id INT NOT NULL,
    tag_id INT NOT NULL,

    PRIMARY KEY (produit_id, tag_id),

    FOREIGN KEY (produit_id) REFERENCES produite(id),
    FOREIGN KEY (tag_id) REFERENCES tag(id)
);

INSERT INTO categorie(id, nom) VALUES
(1, 'Informatique'),
(2, 'Mobilier'),
(3, 'Fournitures'),
(4, 'Electronique'),
(5, 'Reseau');
SELECT * FROM produite;
INSERT INTO produite (
    id,
    nom,
    prix,
    quantite,
    imagee,
    descriptione,
    categorie_id
) VALUES
(1, 'Ordinateur portable HP', 6500, 10, 'hp.jpg',
'PC portable HP Intel Core i5', 1),

(2, 'Chaise de bureau', 850, 12, 'chaise.jpg',
'Chaise ergonomique et confortable', 2),

(3, 'Cahier A4', 15, 100, 'cahier.jpg',
'Cahier de 100 pages', 3),

(4, 'Casque audio', 280, 35, 'casque.jpg',
'Casque audio avec microphone', 4),

(5, 'Routeur WiFi', 450, 8, 'routeur.jpg',
'Routeur WiFi haute performance', 5);

INSERT INTO tag (id, nom) VALUES
(1, 'Nouveau'),
(2, 'Promo'),
(3, 'Bureau'),
(4, 'Sans fil'); 

INSERT INTO produit_tag (produit_id, tag_id) VALUES
(1, 1),
(1, 3),
(2, 2),
(2, 3),
(3, 3),
(4, 2),
(5, 1),
(5, 4);
SELECT * FROM categorie;
SELECT * FROM produite;

SELECT * FROM tag;

