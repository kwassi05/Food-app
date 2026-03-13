CREATE DATABASE IF NOT EXISTS food_menu
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE food_menu;

DROP TABLE IF EXISTS foods;

CREATE TABLE foods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    categorie VARCHAR(100) NOT NULL,
    description TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

INSERT INTO foods (nom, prix, categorie, description) VALUES
('Big Mac', 5.50, 'burger', 'Burger classique au boeuf'),
('Pizza Margherita', 12.00, 'pizza', 'Pizza tomate mozzarella'),
('Salade Marocaine', 9.50, 'salade', 'Salade Marocaine au poulet'),
('Cuisse de Boeuf', 18.90, 'viande', 'Viande grillée avec accompagnement');
