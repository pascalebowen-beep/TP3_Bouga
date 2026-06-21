CREATE DATABASE IF NOT EXISTS gestion_salles;
USE gestion_salles;

CREATE TABLE IF NOT EXISTS salles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    capacite INT NOT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO salles (nom, description, capacite) VALUES 
('Salle Turing', 'Salle de conférence avec projecteur', 50),
('Salle Lovelace', 'Salle de réunion pour petits groupes', 12),
('Salle Hamilton', 'Laboratoire informatique équipé', 25);