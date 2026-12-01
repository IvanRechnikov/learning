SET SESSION cte_max_recursion_depth = 100000;

DROP TABLE IF EXISTS big_users;

CREATE TABLE big_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    status ENUM('active', 'inactive', 'banned') NOT NULL DEFAULT 'active'
);

INSERT INTO big_users (name, email, age, status)
WITH RECURSIVE seq AS (
    SELECT 1 AS n
    UNION ALL
    SELECT n + 1 FROM seq WHERE n < 100000
)
SELECT
    CONCAT('User ', n),
    CONCAT('user', n, '@example.com'),
    18 + (n % 50),
    ELT(1 + (n % 3), 'active', 'inactive', 'banned')
FROM seq;