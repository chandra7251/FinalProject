CREATE TABLE topup_transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    parent_id INT,
    student_id INT,
    amount_original DECIMAL(15,2),
    currency_original VARCHAR(5),
    amount_converted DECIMAL(15,2),
    rate_used DECIMAL(15,6),
    created_at DATETIME,
    FOREIGN KEY (parent_id) REFERENCES users(id),
    FOREIGN KEY (student_id) REFERENCES users(id)
);
