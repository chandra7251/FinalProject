CREATE TABLE exchange_rate_cache (
    id INT AUTO_INCREMENT PRIMARY KEY,
    currency_from VARCHAR(5),
    currency_to VARCHAR(5),
    rate DECIMAL(15,6),
    fetched_at DATETIME,
    ttl INT
);
