-- MiniShop database

CREATE DATABASE minishop;
USE minishop;


-- ========== TABLES ==========

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100) UNIQUE,
  phone VARCHAR(20),
  password VARCHAR(255),
  role VARCHAR(20)          -- customer or admin
);

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50)
);

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  description VARCHAR(255),
  price DECIMAL(8,2),
  stock INT,
  image VARCHAR(255),
  category_id INT,          -- the category of this product
  FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,              -- the user who made this order
  name VARCHAR(100),
  phone VARCHAR(20),
  address VARCHAR(255),
  notes VARCHAR(255),
  total DECIMAL(8,2),
  status VARCHAR(20),       -- Pending, Confirmed, Delivered or Cancelled
  order_date DATE,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT,             -- the order
  product_id INT,           -- the product inside the order
  quantity INT,
  price DECIMAL(8,2),       -- price of one piece
  FOREIGN KEY (order_id) REFERENCES orders(id),
  FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100),
  message VARCHAR(500),
  message_date DATE
);


-- ========== SAMPLE DATA ==========

-- The passwords are hashed. Admin: admin123, customers: customer123
INSERT INTO users (id, name, email, phone, password, role) VALUES
(1, 'Admin', 'admin@sanabel.example', '0700000000', '$2y$10$k5MvMFey1rvd0GGixdmj8OeJ6sw0CpflIwRBG4Qwj.2klZ5xoOCsi', 'admin'),
(2, 'Sara Ali', 'sara@example.com', '0790000001', '$2y$10$nJ9YOM2L2OsI1yazWQAo9.16wM5MqxXrbxAw6Qm29iORoEXTzmWb2', 'customer'),
(3, 'Omar Hasan', 'omar@example.com', '0790000002', '$2y$10$nJ9YOM2L2OsI1yazWQAo9.16wM5MqxXrbxAw6Qm29iORoEXTzmWb2', 'customer'),
(4, 'Lina Saleh', 'lina@example.com', '0790000003', '$2y$10$nJ9YOM2L2OsI1yazWQAo9.16wM5MqxXrbxAw6Qm29iORoEXTzmWb2', 'customer');

INSERT INTO categories (id, name) VALUES
(1, 'Bread'),
(2, 'Cakes'),
(3, 'Pastries & Cookies');

-- The last number is the category id
INSERT INTO products (id, name, description, price, stock, image, category_id) VALUES
(1, 'Braided Bread', 'Soft white bread, braided by hand and baked until golden.', 1.75, 12, 'braided-bread.jpg', 1),
(2, 'Seeded Rolls', 'A tray of soft rolls topped with sesame and sunflower seeds.', 1.50, 20, 'seeded-rolls.jpg', 1),
(3, 'Sesame Bagel', 'A chewy bagel with a crisp crust and plenty of sesame.', 0.60, 30, 'sesame-bagel.jpg', 1),
(4, 'Soft Pretzel', 'A twisted pretzel, crisp outside and soft inside.', 0.75, 18, 'soft-pretzel.jpg', 1),
(5, 'Strawberry Cream Cake', 'Light sponge cake with whipped cream and fresh strawberries.', 12.00, 5, 'strawberry-cake.jpg', 2),
(6, 'Red Velvet Cupcake', 'Red velvet cupcake with a smooth cream cheese topping.', 1.25, 24, 'red-velvet-cupcake.jpg', 2),
(7, 'Blueberry Muffin', 'A soft muffin full of blueberries with a sugar crust.', 1.00, 16, 'blueberry-muffin.jpg', 2),
(8, 'Pecan Pie', 'A crisp pie filled with caramel and toasted pecans.', 8.50, 0, 'pecan-pie.jpg', 2),
(9, 'Butter Croissant', 'Flaky layers made with real butter, baked every morning.', 0.90, 25, 'butter-croissant.jpg', 3),
(10, 'Raspberry Tart', 'A small tart with vanilla cream and fresh raspberries.', 2.25, 10, 'raspberry-tart.jpg', 3),
(11, 'Chocolate Crinkle Cookie', 'A soft chocolate cookie rolled in powdered sugar.', 0.50, 40, 'crinkle-cookie.jpg', 3),
(12, 'Chocolate Chip Cookie', 'A classic cookie with big chocolate chips.', 0.50, 40, 'chocolate-chip-cookie.jpg', 3);

INSERT INTO orders (id, user_id, name, phone, address, notes, total, status, order_date) VALUES
(1001, 4, 'Lina Saleh', '0790000003', 'Garden Street, Amman', '', 5.25, 'Delivered', '2026-12-02'),
(1002, 3, 'Omar Hasan', '0790000002', 'School Street, Amman', '', 8.50, 'Confirmed', '2026-12-15'),
(1003, 2, 'Sara Ali', '0790000001', 'Main Street, Amman', 'Please call me first', 19.10, 'Pending', '2026-12-28');

INSERT INTO order_items (id, order_id, product_id, quantity, price) VALUES
(1, 1001, 1, 3, 1.75),
(2, 1002, 8, 1, 8.50),
(3, 1003, 5, 1, 12.00),
(4, 1003, 9, 4, 0.90),
(5, 1003, 1, 2, 1.75);

INSERT INTO messages (id, name, email, message, message_date) VALUES
(1, 'Omar Hasan', 'omar@example.com', 'Do you make bread without sugar?', '2026-12-20'),
(2, 'Sara Ali', 'sara@example.com', 'Can I order a birthday cake for Friday?', '2026-12-27');
