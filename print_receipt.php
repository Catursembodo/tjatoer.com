<?php
require_once 'includes/database.php';

if (!isset($_GET['sale_id']) && !isset($_GET['nota'])) {
    die('Sale ID or Nota number not provided');
}

$sale_id = null;
$nota = null;

if (isset($_GET['sale_id'])) {
    $sale_id = $_GET['sale_id'];
} elseif (isset($_GET['nota'])) {
    $nota = $_GET['nota'];
}

// Get sale data
if ($sale_id) {
    $stmt = $pdo->prepare("
        SELECT s.*, c.nama_customer
        FROM sales s
        LEFT JOIN customers c ON s.customer_id = c.id
        WHERE s.id = ?
    ");
    $stmt->execute([$sale_id]);
} else {
    $stmt = $pdo->prepare("
        SELECT s.*, c.nama_customer
        FROM sales s
        LEFT JOIN customers c ON s.customer_id = c.id
        WHERE s.no_nota = ?
    ");
    $stmt->execute([$nota]);
}
$sale = $stmt->fetch();

if (!$sale) {
    die('Sale not found');
}

// Get sale details
$stmt = $pdo->prepare("
    SELECT sd.*, p.kode_produk, p.nama_produk
    FROM sales_details sd
    JOIN products p ON sd.product_id = p.id
    WHERE sd.sale_id = ?
");
$stmt->execute([$sale['id']]);
$sale_details = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - <?php echo $sale['no_nota']; ?></title>
    <style>
        @media print {
            body { margin: 0; }
            .receipt { width: 80mm; font-family: 'Courier New', monospace; font-size: 10px; line-height: 1.2; }
            .center { text-align: center; }
            .right { text-align: right; }
            .bold { font-weight: bold; }
            .line { border-bottom: 1px dashed #000; margin: 5px 0; }
        }
        @media screen {
            body { background: #f0f0f0; }
            .receipt { width: 80mm; margin: 20px auto; padding: 10px; background: white; border: 1px solid #ccc; font-family: 'Courier New', monospace; font-size: 10px; line-height: 1.2; }
            .center { text-align: center; }
            .right { text-align: right; }
            .bold { font-weight: bold; }
            .line { border-bottom: 1px dashed #000; margin: 5px 0; }
        }
    </style>
</head>
<body onload="window.print(); window.close();">
    <div class="receipt">
        <div class="center bold">
            APOTEK NUSANTARA CERME<br>
            Jl.Raya Cerme Lor No.18<br>
            Cerme - Gresik<br>
            <br>
        </div>
        <div class="line"></div>
        <div>
            No. Nota: <?php echo $sale['no_nota']; ?><br>
            Tanggal: <?php echo date('d/m/Y H:i', strtotime($sale['tanggal'])); ?><br>
            <?php if ($sale['nama_customer']): ?>
            Customer: <?php echo $sale['nama_customer']; ?><br>
            <?php endif; ?>
        </div>
        <div class="line"></div>
        <div class="bold">
            Kode    Nama Produk               Qty   Harga    Total
        </div>
        <div class="line"></div>
        <?php foreach ($sale_details as $detail): ?>
        <div>
            <?php echo str_pad(substr($detail['kode_produk'], 0, 8), 8); ?>
            <?php echo str_pad(substr($detail['nama_produk'], 0, 20), 20); ?>
            <?php echo str_pad($detail['qty'], 3, ' ', STR_PAD_LEFT); ?>
            <?php echo str_pad(number_format($detail['harga_jual'], 0, ',', '.'), 8, ' ', STR_PAD_LEFT); ?>
            <?php echo str_pad(number_format($detail['subtotal'], 0, ',', '.'), 8, ' ', STR_PAD_LEFT); ?>
        </div>
        <?php endforeach; ?>
        <div class="line"></div>
        <div class="right bold">
            TOTAL: Rp <?php echo number_format($sale['total'], 0, ',', '.'); ?>
        </div>
        <div class="line"></div>
        <div class="center">
            SEMOGA LEKAS SEMBUH<br>
            Terima Kasih<br>
        </div>
        <div class="center">
            <?php echo date('d/m/Y H:i:s'); ?>
        </div>
    </div>
</body>
</html>
