-- Création de la base de données
CREATE DATABASE IF NOT EXISTS adminsuite CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE adminsuite;

-- Table users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table projects
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Exemple d'insertion d'un utilisateur admin (mot de passe: admin123)
INSERT INTO users (name, email, password) VALUES (
    'Admin', 
    'admin@example.com', 
    '$2y$10$exampleHashedPasswordHere'
);

-- Exemple de projet
INSERT INTO projects (name, description) VALUES 
('Projet test', 'Ceci est un projet de test');
