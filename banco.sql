CREATE DATABASE biblioteca_crud;

USE biblioteca_crud;

CREATE TABLE livros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    autor VARCHAR(120) NOT NULL,
    editora VARCHAR(120) NOT NULL,
    ano INT NOT NULL,
    status_disponibilidade ENUM('Disponível', 'Emprestado') NOT NULL DEFAULT 'Disponível'
);