SELECT u.name AS user_name, o.id AS order_id, o.status, o.total 
FROM orders o 
INNER JOIN users u ON o.user_id = u.id;

SELECT name, o.id AS order_id, o.status AS status 
FROM users u 
LEFT JOIN orders o ON o.user_id = u.id;

SELECT name 
FROM users u  
LEFT JOIN orders o ON u.id = o.user_id 
WHERE o.id IS NULL;

SELECT name, o.id AS order_id, o.status AS status 
FROM users u 
LEFT JOIN orders o ON o.user_id = u.id AND o.status = 'paid';

SELECT name, o.id AS order_id, o.status AS status 
FROM users u INNER JOIN orders o ON o.user_id = u.id 
WHERE o.status = 'paid';

SELECT name, o.id AS order_id, o.status AS status 
FROM users u 
LEFT JOIN orders o ON o.user_id = u.id 
WHERE o.status = 'paid';

SELECT name, COALESCE(SUM(o.total), 0) AS total_paid 
FROM users u 
LEFT JOIN orders o ON u.id = o.user_id AND o.status = 'paid' 
GROUP BY u.id;

SELECT name, SUM(o.total) AS total_paid 
FROM users u
LEFT JOIN orders o ON u.id = o.user_id AND o.status = 'paid'
GROUP BY u.id
HAVING SUM(o.total) > 4000;

SELECT o.id AS order_id, p.name AS product_name, oi.quantity, p.price, oi.quantity * p.price AS line_total 
FROM orders o 
JOIN order_items oi ON o.id = oi.order_id 
JOIN products p ON p.id = oi.product_id;

SELECT o.id AS order_id, o.total, SUM(oi.quantity * p.price) AS calculated_total, o.total = SUM(oi.quantity * p.price) AS is_equal
FROM orders o
JOIN order_items oi ON o.id = oi.order_id
JOIN products p ON p.id = oi.product_id
GROUP BY o.id, o.total;