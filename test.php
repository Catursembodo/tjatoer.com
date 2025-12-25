<?php
include 'includes/database.php';

try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM suppliers");
    $supplier_count = $stmt->fetchColumn();
    echo "Suppliers count: $supplier_count\n";

    $stmt = $pdo->query("SELECT COUNT(*) FROM products");
    $product_count = $stmt->fetchColumn();
    echo "Products count: $product_count\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
