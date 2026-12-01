DROP TABLE IF EXISTS accounts;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    status ENUM('pending', 'paid', 'cancelled') NOT NULL DEFAULT 'pending',
    total DECIMAL(10, 2) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL
);

CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

INSERT INTO users (name, email) VALUES
('Иван', 'ivan@example.com'),
('Мария', 'maria@example.com'),
('Пётр', 'petr@example.com'),
('Анна', 'anna@example.com'),
('Сергей', 'sergey@example.com');

INSERT INTO orders (user_id, status, total) VALUES
(1, 'paid', 5000.00),
(1, 'pending', 1500.00),
(1, 'paid', 3000.00),
(2, 'paid', 8000.00),
(5, 'cancelled', 2000.00);

INSERT INTO products (name, price) VALUES
('Ноутбук', 80000.00),
('Мышь', 1500.00),
('Клавиатура', 5000.00),
('Монитор', 30000.00);

INSERT INTO order_items (order_id, product_id, quantity) VALUES
(1, 1, 1), (1, 2, 2),
(2, 3, 1),
(3, 4, 1),
(4, 2, 3), (4, 3, 1),
(5, 2, 1);

CREATE TABLE accounts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    balance DECIMAL(10, 2) NOT NULL DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

INSERT INTO accounts (user_id, balance) VALUES
(1, 1000.00),
(2, 500.00);