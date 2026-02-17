<?php
// Database setup script for Repo website

// Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');

echo "<h2>Setting up the database for Repo website...</h2>\n";

try {
    // Connect to MySQL without specifying a database
    $pdo = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    // Read the SQL file
    $sql = file_get_contents('database.sql');
    
    if ($sql === false) {
        throw new Exception("Could not read database.sql file");
    }

    // Execute the SQL
    $pdo->exec($sql);
    
    echo "<p style='color: green;'>✓ Database and tables created successfully!</p>\n";
    echo "<p style='color: green;'>✓ Database name: repo_db</p>\n";
    echo "<p style='color: green;'>✓ Default admin user created (username: admin, password: admin123)</p>\n";
    
    // Test the connection with the actual config
    include 'config.php';
    
    if ($conn->connect_error) {
        throw new Exception("Failed to connect to the database: " . $conn->connect_error);
    }
    
    echo "<p style='color: green;'>✓ Successfully connected to the database!</p>\n";
    
    // Show tables in the database
    $result = $conn->query("SHOW TABLES");
    echo "<h3>Tables in the database:</h3>\n<ul>\n";
    while ($row = $result->fetch_assoc()) {
        echo "<li>" . implode("</li><li>", $row) . "</li>\n";
    }
    echo "</ul>\n";
    
    $conn->close();

} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>\n";
    echo "<p>Please make sure XAMPP is running with Apache and MySQL services started.</p>\n";
}

echo "<br><a href='index.php' style='color: blue; text-decoration: underline;'>Go to Homepage</a>";
?>