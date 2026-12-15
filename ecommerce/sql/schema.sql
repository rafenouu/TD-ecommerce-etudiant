CREATE DATABASE IF NOT EXISTS shop_db;
USE shop_db;

CREATE TABLE IF NOT EXISTS categorie (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS produit (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    categorie_id INT UNSIGNED NOT NULL,
    nom VARCHAR(150) NOT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    description TEXT NULL,
    prix DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255) NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

INSERT IGNORE INTO categorie (id, nom, slug) VALUES
    (1, 'Vêtements', 'vetements'),
    (2, 'Électronique', 'electronique'),
    (3, 'Maison', 'maison');

INSERT IGNORE INTO produit (id, categorie_id, nom, slug, description, prix, stock, image) VALUES
    (1, 1, 'T-shirt coton', 't-shirt-coton', 'T-shirt simple et confortable.', 25.00, 10, NULL),
    (2, 2, 'Écouteurs sans fil', 'ecouteurs-sans-fil', 'Son clair au quotidien.', 49.00, 6, NULL),
    (3, 3, 'Mug céramique', 'mug-ceramique', 'Mug 300 ml pour café ou thé.', 12.00, 20, NULL);