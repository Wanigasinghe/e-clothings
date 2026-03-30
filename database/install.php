<?php
// Database installation script for XAMPP
$host = 'localhost';
$username = 'root';
$password = '';

try {
    // Connect to MySQL server (without selecting database)
    $pdo = new PDO("mysql:host=$host;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Read and execute schema file
    $schema = file_get_contents('schema.sql');
    $statements = explode(';', $schema);
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            $pdo->exec($statement);
        }
    }
    
    echo "Database installed successfully!";
    echo "<br><br>";
    echo "Default admin credentials:<br>";
    echo "Email: admin@oceanwear.com<br>";
    echo "Password: password<br>";
    echo "<br><a href='../index.php'>Go to Website</a>";
    
} catch(PDOException $e) {
    die("Installation failed: " . $e->getMessage());
}
?>