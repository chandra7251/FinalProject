CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    name VARCHAR(100),
    type ENUM('income','expense'),
    is_global TINYINT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
