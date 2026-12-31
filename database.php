
CREATE DATABASE IF NOT EXISTS jelajah_indonesia;

USE jelajah_indonesia;

CREATE TABLE IF NOT EXISTS pesan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    pesan TEXT NOT NULL
);
