<?php
require_once 'includes/database.php';

try {
    $new_hash = password_hash('admin', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
    $stmt->execute([$new_hash, 'admin']);
    echo "Admin password updated successfully.\n";
    echo "New hash: " . $new_hash . "\n";
} catch (PDOException $e) {
    echo "Error updating password: " . $e->getMessage() . "\n";
}
?>
