<?php
session_start();
require_once 'includes/database.php';

// Simulate login POST data
$_POST['username'] = 'admin';
$_POST['password'] = 'admin';

// Copy the login logic from index.php
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (!empty($username) && !empty($password)) {
    // Prevent SQL injection using prepared statements
    $stmt = $pdo->prepare("SELECT id, username, password, role, menu_access FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['menu_access'] = $user['menu_access'];
        echo "Login successful! User: " . $_SESSION['username'] . ", Role: " . $_SESSION['role'] . "\n";
    } else {
        echo "Login failed: Invalid username or password\n";
    }
} else {
    echo "Missing username or password\n";
}
?>
