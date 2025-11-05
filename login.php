<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Check if config.php exists
if (!file_exists('config.php')) {
    die("Error: config.php file not found. Please create it first.");
}

require_once 'config.php';

// Check if $pdo is defined
if (!isset($pdo)) {
    die("Error: Database connection failed. Please check config.php");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['message'] = 'Login successful!';
            $_SESSION['message_type'] = 'success';
            header('Location: index.php');
            exit;
        } else {
            $_SESSION['message'] = 'Invalid username or password';
            $_SESSION['message_type'] = 'error';
            header('Location: index.php');
            exit;
        }
    } catch(PDOException $e) {
        $_SESSION['message'] = 'Database error: ' . $e->getMessage();
        $_SESSION['message_type'] = 'error';
        header('Location: index.php');
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
?>

