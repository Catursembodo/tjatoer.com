<?php
require_once 'includes/database.php';

try {
    $stmt = $pdo->prepare("SELECT id, username, password, role, menu_access FROM users WHERE username = ?");
    $stmt->execute(['admin']);
    $user = $stmt->fetch();

    if ($user) {
        echo "User found:\n";
        echo "ID: " . $user['id'] . "\n";
        echo "Username: " . $user['username'] . "\n";
        echo "Password hash: " . $user['password'] . "\n";
        echo "Role: " . $user['role'] . "\n";
        echo "Menu access: " . $user['menu_access'] . "\n";

        // Test password verification
        $password = 'admin';
        if (password_verify($password, $user['password'])) {
            echo "Password verification: SUCCESS\n";
        } else {
            echo "Password verification: FAILED\n";
        }
    } else {
        echo "Admin user not found!\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
