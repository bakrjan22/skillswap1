CREATE DATABASE IF NOT EXISTS skillswap;
USE skillswap;

CREATE TABLE IF NOT EXISTS utilisateurs (
    id int PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR (255) NOT NULL,
    role ENUM ('membre', 'administrateur') NOT NULL DEFAULT ('membre'),
    date_inscription DATE NOT NULL  DEFAULT current_date 
);

CREATE TABLE IF NOT EXISTS ateliers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    date_heure DATETIME NOT NULL CHECK (date_heure > current_timestamp),
    lieu VARCHAR (255) NOT NULL ,
    places INT  NOT NULL CHECK (places > 0),
    prix DECIMAL (10,2) NOT NULL check (prix >=0),
    niveau ENUM ('debutant', 'intermediaire', 'avance') NOT NULL,
    animateur_id INT NOT NULL,
    constraint fk_ateliers_utilisateurs foreign key (animateur_id) references utilisateurs(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS competences (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR (50) NOT NULL UNIQUE ,
    domaine VARCHAR (50) NOT NULL
);

CREATE TABLE IF NOT EXISTS ateliers_competences(
    id INT PRIMARY KEY AUTO_INCREMENT,
    competence_id INT NOT NULL,
    atelier_id INT NOT NULL,
    
    CONSTRAINT fk_ateliers_competences_competences foreign key (competence_id) references competences(id) ON DELETE CASCADE,
    CONSTRAINT fk_ateliers_competences_ateliers foreign key (atelier_id) references ateliers(id) ON DELETE CASCADE
);