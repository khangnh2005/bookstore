CREATE DATABASE IF NOT EXISTS bookstore
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE bookstore;

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  author VARCHAR(150) NOT NULL,
  category VARCHAR(100) NOT NULL,
  price INT NOT NULL DEFAULT 0,
  stock INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO books (title, author, category, price, stock) VALUES
  ('Clean Code', 'Robert C. Martin', 'Kỹ thuật phần mềm', 320000, 15),
  ('Lập trình PHP & MySQL thực chiến', 'Nguyễn Văn An', 'Web Development', 185000, 24),
  ('Docker cho lập trình viên', 'Trần Minh Khôi', 'DevOps', 240000, 12),
  ('Designing Data-Intensive Applications', 'Martin Kleppmann', 'Hệ thống phân tán', 450000, 8),
  ('Nhà giả kim', 'Paulo Coelho', 'Văn học', 89000, 40),
  ('Đắc nhân tâm', 'Dale Carnegie', 'Kỹ năng sống', 95000, 35);
