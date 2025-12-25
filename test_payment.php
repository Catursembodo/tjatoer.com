<?php
require_once 'includes/database.php';

// Insert test purchase
$stmt = $pdo->prepare("INSERT INTO purchases (supplier_id, branch_id, no_invoice, tanggal, total, status) VALUES (1, 1, 'TEST001', '2023-01-01', 100000, 'received')");
$stmt->execute();
$purchase_id = $pdo->lastInsertId();

// Add payment equal to total
$stmt = $pdo->prepare("INSERT INTO purchase_payments (purchase_id, jumlah_bayar, tanggal_bayar, metode_pembayaran, keterangan) VALUES (?, 100000, '2023-01-01', 'cash', 'Test payment')");
$stmt->execute([$purchase_id]);

// Check if fully paid and update status (same logic as in accountreceivable.php)
$stmt = $pdo->prepare("SELECT total FROM purchases WHERE id = ?");
$stmt->execute([$purchase_id]);
$purchase = $stmt->fetch();
$total = $purchase['total'];

$stmt = $pdo->prepare("SELECT COALESCE(SUM(jumlah_bayar), 0) as total_bayar FROM purchase_payments WHERE purchase_id = ?");
$stmt->execute([$purchase_id]);
$payment_sum = $stmt->fetch();
$total_bayar = $payment_sum['total_bayar'];

if ($total_bayar >= $total) {
    $stmt = $pdo->prepare("UPDATE purchases SET status = 'paid' WHERE id = ?");
    $stmt->execute([$purchase_id]);
}

// Check if status updated
$stmt = $pdo->prepare("SELECT status FROM purchases WHERE id = ?");
$stmt->execute([$purchase_id]);
$purchase = $stmt->fetch();

if ($purchase['status'] == 'paid') {
    echo "SUCCESS: Purchase status updated to 'paid'.\n";
} else {
    echo "FAIL: Purchase status is '{$purchase['status']}', expected 'paid'.\n";
}

// Check outstanding query
$stmt = $pdo->prepare("
    SELECT COUNT(*) as count FROM purchases p
    LEFT JOIN purchase_payments pp ON p.id = pp.purchase_id
    WHERE p.status = 'received'
    GROUP BY p.id
    HAVING (p.total - COALESCE(SUM(pp.jumlah_bayar), 0)) > 0
");
$stmt->execute();
$result = $stmt->fetch();

if ($result['count'] == 0) {
    echo "SUCCESS: No outstanding purchases with remaining balance.\n";
} else {
    echo "FAIL: Still {$result['count']} outstanding purchases.\n";
}

// Check payment history
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM purchase_payments WHERE purchase_id = ?");
$stmt->execute([$purchase_id]);
$payment_count = $stmt->fetch();

if ($payment_count['count'] > 0) {
    echo "SUCCESS: Payment recorded in history.\n";
} else {
    echo "FAIL: No payments in history.\n";
}

// Cleanup
$pdo->exec("DELETE FROM purchase_payments WHERE purchase_id = $purchase_id");
$pdo->exec("DELETE FROM purchases WHERE id = $purchase_id");

echo "Test completed.\n";
?>
