CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    title VARCHAR(200),
    body TEXT,
    channel ENUM('push','email'),
    status ENUM('sent','failed') DEFAULT 'sent',
    created_at DATETIME,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
