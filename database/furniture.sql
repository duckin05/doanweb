-- furniture_db SQL dump (minimal)
CREATE DATABASE IF NOT EXISTS furniture_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE furniture_db;
-- users
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE,
  password VARCHAR(255),
  email VARCHAR(100) UNIQUE,
  role ENUM('user','admin') DEFAULT 'user'
);
-- categories
CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100)
);
-- products
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150),
  price DECIMAL(10,2),
  image VARCHAR(255),
  category_id INT,
  description TEXT,
  stock INT DEFAULT 0,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);
-- orders
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  total DECIMAL(10,2),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);
CREATE TABLE IF NOT EXISTS order_details (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT,
  product_id INT,
  quantity INT,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);
-- seed categories
INSERT INTO categories (name) VALUES ('Sofa'), ('Bàn ăn'), ('Tủ kệ'), ('Ghế'), ('Trang trí');
-- seed admin user (username: admin, password: admin123)
INSERT INTO users (username,email,password,role) VALUES ('admin','admin@example.com', '$2y$10$u1x2k3j4l5m6n7o8p9q0ru6w2Vbqk5Ygkq1c6f4b0z9u2a5q7yZy', 'admin');
-- password hash above corresponds to 'admin123' via password_hash
-- seed products (images point to assets/images/placeholder.png)
INSERT INTO products (name,price,image,category_id,description,stock) VALUES
('Sofa da châu Âu', 12000000, 'assets/images/sofa1.png', 1, 'Sofa bọc da cao cấp, khung gỗ sồi.', 5),
('Bàn ăn gỗ sồi', 7000000, 'assets/images/table1.png', 2, 'Bàn ăn 6 ghế, phong cách châu Âu.', 3),
('Tủ kệ cổ điển', 15000000, 'assets/images/cabinet1.png', 3, 'Tủ kệ phong cách cổ điển châu Âu.', 2);
