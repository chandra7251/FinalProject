CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50)
);

INSERT INTO roles (name) VALUES
('admin'),
('mahasiswa'),
('orangtua');

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password_hash VARCHAR(255),
    role_id INT,
    currency_pref VARCHAR(5),
    balance DECIMAL(15,2) DEFAULT 0,
    created_at DATETIME,
    FOREIGN KEY (role_id) REFERENCES roles(id)
);
