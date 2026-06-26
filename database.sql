CREATE DATABASE IF NOT EXISTS student_crud 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE student_crud;

CREATE TABLE IF NOT EXISTS student (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20),
    gender ENUM('Male','Female','Other') DEFAULT 'Other',
    major VARCHAR(100) NOT NULL,
    address VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO student (name, email, phone, gender,major, address) VALUES
('Lê Chí Toàn','toanhoi@gmail.com','0985275318','Male','ăn rồi báo','Cái nước'),
('Nguyễn Hoàng Gia','giaden@gmail.com','0985373578','Female','ăn rồi ngủ','Phừng 8'),
('Lê Vủ Lực','lucmonhon@gmail.com','0962387677','Male','jet jet','Cái nước');
