<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'aladdin_wwp');
define('DB_USER', 'root'); // Replace with your DB user
define('DB_PASS', '');     // Replace with your DB password

// PDO connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Site configuration
define('SITE_NAME', 'Aladdin Tech - Win Win Pay');
define('EXCHANGE_RATE', 56.64); // PHP to USD rate as per PPTX
?>