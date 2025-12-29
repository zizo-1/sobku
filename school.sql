CREATE DATABASE school;

USE school;

CREATE TABLE incidents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  type VARCHAR(50),
  description TEXT,
  date DATE,
  status VARCHAR(20)
);