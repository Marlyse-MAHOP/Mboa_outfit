-- Base de données : mboa_outfit
CREATE DATABASE IF NOT EXISTS mboa_outfit CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE mboa_outfit;

-- Table des utilisateurs
CREATE TABLE utilisateurs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  email VARCHAR(150) UNIQUE NOT NULL,
  mot_de_passe VARCHAR(255) NOT NULL,
  adresse TEXT,
  telephone VARCHAR(20),
  role ENUM('client', 'admin') DEFAULT 'client',
  date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des catégories (ex : Bamiléké, Bassa, Nord, etc.)
CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  description TEXT
);

-- Table des produits
CREATE TABLE produits (
  id INT AUTO_INCREMENT PRIMARY KEY, 
  nom VARCHAR(150) NOT NULL,
  description TEXT,
  prix DECIMAL(10,2) NOT NULL,
  stock INT DEFAULT 0,
  taille VARCHAR(20),
  couleur VARCHAR(50),
  image_url VARCHAR(255),
  categorie_id INT,
  date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Table du panier
CREATE TABLE panier (
  id INT AUTO_INCREMENT PRIMARY KEY,
  utilisateur_id INT NOT NULL,
  produit_id INT NOT NULL,
  quantite INT DEFAULT 1,
  date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
  FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE
);

-- Table des commandes
CREATE TABLE commandes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  utilisateur_id INT NOT NULL,
  date_commande TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  statut ENUM('en_attente', 'validee', 'expediee', 'livree', 'annulee') DEFAULT 'en_attente',
  total DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

-- Détails des commandes (les produits liés à une commande)
CREATE TABLE commande_details (
  id INT AUTO_INCREMENT PRIMARY KEY,
  commande_id INT NOT NULL,
  produit_id INT NOT NULL,
  quantite INT NOT NULL,
  prix_unitaire DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
  FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE
);

-- Table des paiements
CREATE TABLE paiements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  commande_id INT NOT NULL,
  methode ENUM('MobileMoney', 'CarteBancaire', 'Cash') DEFAULT 'MobileMoney',
  montant DECIMAL(10,2) NOT NULL,
  date_paiement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  statut ENUM('en_attente', 'effectue', 'echoue') DEFAULT 'en_attente',
  FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE
);

-- Table des avis/commentaires
CREATE TABLE avis (
  id INT AUTO_INCREMENT PRIMARY KEY,
  utilisateur_id INT NOT NULL,
  produit_id INT NOT NULL,
  note INT CHECK (note BETWEEN 1 AND 5),
  commentaire TEXT,
  date_avis TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
  FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE
);

-- Données de test
INSERT INTO categories (nom, description) VALUES
('Bamiléké', 'Tenues traditionnelles Bamiléké'),
('Bassa', 'Vêtements et accessoires du peuple Bassa'),
('Nord', 'Habits du Grand Nord Camerounais'),
('Sawa', 'Tissus et tenues du littoral camerounais');

INSERT INTO produits (nom, description, prix, stock, taille, couleur, image_url, categorie_id)
VALUES
('Kaba Ngondo', 'Robe traditionnelle sawa', 15000, 10, 'L', 'Bleu', 'img/kaba.jpg', 4),
('Sanja Brodé', 'Tenue dapparat bamiléké', 30000, 5, 'XL', 'Rouge', 'img/sanja.jpg', 1),
('Gandoura du Nord', 'Tissu léger porté dans le Sahel', 20000, 7, 'M', 'Blanc', 'img/gandoura.jpg', 3);
