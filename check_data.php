<?php
require_once 'includes/database.php';

try {
    $suppliers = $pdo->query("SELECT COUNT(*) as count FROM suppliers")->fetch()['count'];
    $products = $pdo->query("SELECT COUNT(*) as count FROM products")->fetch()['count'];
    $branches = $pdo->query("SELECT COUNT(*) as count FROM branches")->fetch()['count'];

    echo "Suppliers: $suppliers\n";
    echo "Products: $products\n";
    echo "Branches: $branches\n";

    if ($suppliers > 0) {
        echo "Sample suppliers:\n";
        $stmt = $pdo->query("SELECT id, nama_supplier FROM suppliers LIMIT 5");
        while ($row = $stmt->fetch()) {
            echo "- {$row['id']}: {$row['nama_supplier']}\n";
        }
    }

    if ($products > 0) {
        echo "Sample products:\n";
        $stmt = $pdo->query("SELECT id, nama_produk FROM products LIMIT 5");
        while ($row = $stmt->fetch()) {
            echo "- {$row['id']}: {$row['nama_produk']}\n";
        }
    }

    if ($branches > 0) {
        echo "Sample branches:\n";
        $stmt = $pdo->query("SELECT id, nama_cabang FROM branches LIMIT 5");
        while ($row = $stmt->fetch()) {
            echo "- {$row['id']}: {$row['nama_cabang']}\n";
        }
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
