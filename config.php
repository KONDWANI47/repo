<?php
// Database Configuration for XAMPP Local Server
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'repo_db');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// reCAPTCHA Configuration
// Get your keys from: https://www.google.com/recaptcha/admin
define('RECAPTCHA_SITE_KEY', '6LdJvEosAAAAAGUtRBJQTKQR6qFb9bhtr5FwMywr');
define('RECAPTCHA_SECRET_KEY', '6LdJvEosAAAAANaCC-eQVs8BBlPg8-7NmInf8agN');
?>
