<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Testing Database Connection</h2>";

// Test 1: Check if MySQL is running
echo "<h3>1. Checking MySQL connection...</h3>";
$host = 'localhost';
$username = 'root';
$password = '';

try {
    $testConnection = new PDO("mysql:host=$host", $username, $password);
    echo "✅ MySQL is running!<br>";
} catch(PDOException $e) {
    echo "❌ MySQL connection failed: " . $e->getMessage() . "<br>";
    echo "Make sure MySQL is started in XAMPP Control Panel<br>";
    exit;
}

// Test 2: Check if database exists
echo "<h3>2. Checking if 'login_app' database exists...</h3>";
try {
    $pdo = new PDO("mysql:host=$host;dbname=login_app", $username, $password);
    echo "✅ Database 'login_app' exists!<br>";
} catch(PDOException $e) {
    echo "❌ Database 'login_app' not found: " . $e->getMessage() . "<br>";
    echo "Please create the database in phpMyAdmin<br>";
    exit;
}

// Test 3: Check if users table exists
echo "<h3>3. Checking if 'users' table exists...</h3>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $count = $stmt->fetchColumn();
    echo "✅ Table 'users' exists with $count users!<br>";
} catch(PDOException $e) {
    echo "❌ Table 'users' not found: " . $e->getMessage() . "<br>";
    echo "Please run the CREATE TABLE SQL in phpMyAdmin<br>";
    exit;
}

echo "<h3>✅ All tests passed! Your database is ready.</h3>";
echo "<p><a href='index.php'>Go to Login Page</a></p>";
?>

