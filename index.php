<?php
ob_start();
session_start();
require_once 'includes/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Show login form
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        // Prevent SQL injection using prepared statements
        $stmt = $pdo->prepare("SELECT id, username, password, role, menu_access FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['menu_access'] = $user['menu_access'];
            header('Location: index.php');
            exit;
        } else {
            $error = "Invalid username or password";
        }
    }

    // Login form
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Tjatoer App - Login</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
        <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body class="login-bg">
        <div class="login-container">
            <div class="row justify-content-center align-items-center vh-100">
                <div class="col-12 col-sm-8 col-md-6 col-lg-4">
                    <div class="login-card card shadow-lg">
                        <div class="card-header bg-primary text-white text-center">
                            <h3 class="mb-0"><i class="bi bi-shield-lock"></i> Tjatoer.com</h3>
                        </div>
                        <div class="card-body">
                            <?php if (isset($error)): ?>
                                <div class="alert alert-danger"><?php echo $error; ?></div>
                            <?php endif; ?>
                            <form method="post">
                                <div class="mb-3 input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control" id="username" name="username" placeholder="Username" required autocomplete="off">
                                </div>
                                <div class="mb-3 input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-box-arrow-in-right"></i> Login</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
    <?php
    exit;
}

// User is logged in, show dashboard
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tjatoer.com</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="?module=dashboard">Tjatoer App</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    
                    <li class="nav-item">
                        <a class="nav-link" href="?module=dashboard">Dashboard</a>
                    </li>
                    
                    <?php if ($_SESSION['role'] == 'admin' || strpos($_SESSION['menu_access'], 'master') !== false): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="masterDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Master
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="masterDropdown">
                            <?php if ($_SESSION['role'] == 'admin' || strpos($_SESSION['menu_access'], 'companies') !== false): ?>
                                <a class="dropdown-item" href="?module=companies">Perusahaan</a>
                            <?php endif; ?>
                            <?php if ($_SESSION['role'] == 'admin' || strpos($_SESSION['menu_access'], 'branches') !== false): ?>
                                <a class="dropdown-item" href="?module=branches">Cabang</a>
                            <?php endif; ?>
                            <?php if ($_SESSION['role'] == 'admin' || strpos($_SESSION['menu_access'], 'suppliers') !== false): ?>
                                <a class="dropdown-item" href="?module=suppliers">Suppliers</a>
                            <?php endif; ?>
                            <?php if ($_SESSION['role'] == 'admin' || strpos($_SESSION['menu_access'], 'customers') !== false): ?>
                                <a class="dropdown-item" href="?module=customers">Customers</a>
                            <?php endif; ?>
                        </ul>
                    </li>
                    <?php endif; ?>
                    <?php if ($_SESSION['role'] == 'admin' || strpos($_SESSION['menu_access'], 'products') !== false): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="produkDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Produk
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="produkDropdown">
                            <li><a class="dropdown-item" href="?module=categoryproduk">Kategori Produk</a></li>
                            <li><a class="dropdown-item" href="?module=brands">Merk Produk</a></li>
                            <li><a class="dropdown-item" href="?module=products">Produk</a></li>
                            <li><a class="dropdown-item" href="?module=stock">Stock</a></li>
                            <li><a class="dropdown-item" href="?module=stockcard">Kartu Stock</a></li>
                            <li><a class="dropdown-item" href="?module=adjustmentstock">Adjustment Stock</a></li>
                        </ul>
                    </li>
                    <?php endif; ?>
                    <?php if ($_SESSION['role'] == 'admin' || strpos($_SESSION['menu_access'], 'purchases') !== false): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="pembelianDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Pembelian
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="pembelianDropdown">
                            <li><a class="dropdown-item" href="?module=purchases">Invoice Pembelian</a></li>
                            <li><a class="dropdown-item" href="?module=accountreceivable">Pelunasan Pembelian</a></li>
                            <!-- <li><a class="dropdown-item" href="?module=products">Produk</a></li> -->
                        </ul>
                    </li>
                    <?php endif; ?>
                    <?php if ($_SESSION['role'] == 'admin' || strpos($_SESSION['menu_access'], 'sales') !== false): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="penjualanDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Penjualan
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="penjualanDropdown">
                            <li><a class="dropdown-item" href="?module=sales">Invoice Penjualan</a></li>
                            <li><a class="dropdown-item" href="?module=salesprint">Cetak Ulang Nota</a></li>
                            <!-- <li><a class="dropdown-item" href="?module=accountpayable">Pelunasan Penjualan</a></li> -->
                            <!-- <li><a class="dropdown-item" href="?module=products">Produk</a></li> -->
                        </ul>
                    </li>
                    <?php endif; ?>
                    <?php if ($_SESSION['role'] == 'admin' || strpos($_SESSION['menu_access'], 'expenses') !== false): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="akuntansiDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Akuntansi
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="akuntansiDropdown">
                            <li><a class="dropdown-item" href="?module=modal">Modal Usaha</a></li>
                            <li><a class="dropdown-item" href="?module=expenses">Biaya</a></li>
                            <!-- <li><a class="dropdown-item" href="?module=accountpayable">Pelunasan Penjualan</a></li> -->
                            <!-- <li><a class="dropdown-item" href="?module=products">Produk</a></li> -->
                        </ul>
                    </li>
                    <?php endif; ?>
                    <?php if ($_SESSION['role'] == 'admin' || strpos($_SESSION['menu_access'], 'reports') !== false): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="laporanDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Laporan
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="laporanDropdown">
                            <li><a class="dropdown-item" href="?module=inventorystock">Persediaan Produk</a></li>
                            <li><a class="dropdown-item" href="?module=salesreport">Profit Penjualan</a></li>
                            <li><a class="dropdown-item" href="?module=accountreport">Keuangan</a></li>
                            
                            <!-- <li><a class="dropdown-item" href="?module=products">Produk</a></li> -->
                        </ul>
                        
                    </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <?php echo $_SESSION['username']; ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?logout=1">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php
        $module = $_GET['module'] ?? 'dashboard';
        $module_file = "modules/{$module}.php";

        if (file_exists($module_file)) {
            include $module_file;
        } else {
            echo "<h2>Welcome to Retail Application Dashboard</h2>";
            echo "<p>Select a module from the menu above.</p>";
        }
        ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>

<?php
// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}
?>
