CREATE DATABASE IF NOT EXISTS skillswap;
USE skillswap;
CREATE TABLE utilisateur (
   id INT AUTO_INCREMENT,
   nom VARCHAR(50) NOT NULL,
   email VARCHAR(100) 
)