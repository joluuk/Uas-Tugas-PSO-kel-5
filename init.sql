-- File: init.sql
USE kampus_db;

CREATE TABLE IF NOT EXISTS mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    nim VARCHAR(20)
);

INSERT INTO mahasiswa (nama, nim) VALUES 
('Djoko', '12345678'),
('Sapardji', '87654321'),
('Siti', '11223344');