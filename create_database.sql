CREATE DATABASE IF NOT EXISTS aladdin_wwp;

USE aladdin_wwp;

CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(50) NOT NULL UNIQUE,
    setting_value TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO
    settings (setting_key, setting_value)
VALUES (
        'site_name',
        'Aladdin Tech - Win Win Pay'
    ),
    ('exchange_rate', '56.64');