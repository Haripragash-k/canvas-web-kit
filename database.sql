-- database.sql
DROP DATABASE IF EXISTS shopdb;
CREATE DATABASE shopdb CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE shopdb;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150),
  email VARCHAR(255) UNIQUE,
  password VARCHAR(255),
  is_admin TINYINT(1) DEFAULT 0,
  email_verified TINYINT(1) DEFAULT 0,
  created_at DATETIME
);

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100)
);

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255),
  price DECIMAL(10,2),
  short_desc VARCHAR(255),
  description TEXT,
  category_id INT,
  image_url VARCHAR(1024),
  created_at DATETIME,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  total_amount DECIMAL(10,2),
  status VARCHAR(50),
  created_at DATETIME,
  shipping_address TEXT,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT,
  product_id INT,
  price DECIMAL(10,2),
  qty INT,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- email verification tokens
CREATE TABLE email_verifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  token VARCHAR(255),
  used TINYINT(1) DEFAULT 0,
  created_at DATETIME,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- password resets (token + otp)
CREATE TABLE password_resets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  token VARCHAR(255),
  otp VARCHAR(10),
  used TINYINT(1) DEFAULT 0,
  created_at DATETIME,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- sample data
INSERT INTO users (name,email,password,is_admin,email_verified,created_at) VALUES
('Admin User','admin@example.com','$2y$10$wH/7k3Zk2wqzYxQ7N5x5GOGx4xwA0b6Xo2xwIYMY7Vg9Q2x6w1M1a',1,1,NOW()),
('Test User','user@example.com','$2y$10$d1ODfJbQ7nQbYc6kXyFzOOS3s5oN2H2Gf0Y7b1X1bZ4cA9q7k3e1S',0,1,NOW());

INSERT INTO categories (name) VALUES ('Clothing'),('Electronics'),('Home'),('Books');

INSERT INTO products (name,price,short_desc,description,category_id,image_url,created_at) VALUES
('Men T-Shirt',399.00,'Comfort cotton tee','Soft cotton men t-shirt, multiple sizes',1,'https://images.unsplash.com/photo-1520975698513-5e9ad9f7b7f4',NOW()),
('Women Dress',1299.00,'Stylish dress','Elegant designs for daily wear',1,'https://images.unsplash.com/photo-1541099649105-f69ad21f3246',NOW()),
('Wireless Headphones',2499.00,'Noise cancelling','Over-ear wireless headphones with mic',2,'https://images.unsplash.com/photo-1512496015851-a90fb38ba796',NOW()),
('Smartphone',14999.00,'6.5" display','Latest mid-range smartphone with good battery',2,'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9',NOW()),
('Blender',3499.00,'500W Motor','Multi-purpose kitchen blender',3,'https://images.unsplash.com/photo-1586201375756-5f4b1b1eab5e',NOW()),
('Coffee Maker',4999.00,'12-cup','Automatic coffee maker',3,'https://images.unsplash.com/photo-1511920170033-f8396924c348',NOW()),
('Cookbook',799.00,'Recipes','Delicious recipes for beginners',4,'https://images.unsplash.com/photo-1514986888952-8cd320577b61',NOW()),
('Novel: The Journey',399.00,'Fiction novel','A thrilling fiction novel',4,'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f',NOW()),
('Backpack',999.00,'30L capacity','Durable backpack for travel',3,'https://images.unsplash.com/photo-1501426026826-31c667bdf23d',NOW()),
('Sneakers',1999.00,'Comfort fit','Daily wear sneakers',1,'https://images.unsplash.com/photo-1519744792095-2f2205e87b6f',NOW()),
('Wireless Mouse',499.00,'Ergonomic','Wireless mouse with USB receiver',2,'https://images.unsplash.com/photo-1517336714731-489689fd1ca8',NOW()),
('Water Bottle',299.00,'1L steel','Insulated water bottle',3,'https://images.unsplash.com/photo-1509223197845-458d87318791',NOW());
