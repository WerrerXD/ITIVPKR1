DROP DATABASE IF EXISTS itivp_labs;
CREATE DATABASE itivp_labs;
USE itivp_labs;

CREATE TABLE passwords (
id INT PRIMARY KEY AUTO_INCREMENT,
login VARCHAR(255) NOT NULL,
encrypted_password VARCHAR(500) NOT NULL,
website VARCHAR(255),
description TEXT,
created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
category VARCHAR(255),
is_active ENUM('active', 'inactive') DEFAULT 'active'
);
