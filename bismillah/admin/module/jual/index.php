<?php
session_start();

// ========== BYPASS SEMUA ERROR ==========
error_reporting(E_ALL);
ini_set('display_errors', 1);

// KONEKSI LANGSUNG KE DB_FURNITURE
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'db_furniture';

try {
    $db = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("<div style='background:#f8d7da;color:#721c24;padding:20px;border-radius:5px;'>
            <h3>❌ DATABASE ERROR</h3>
            <p><strong>db_furniture</strong> tidak bisa diakses!</p>
            <p>Error: " . $e->getMessage() . "</p>
         </div>");
}

// ========== CEK & BUAT TABEL JIKA BELUM ADA ==========
$db->exec("CREATE TABLE IF NOT EXISTS keranjang_temp (
    id_temp INT PRIMARY KEY AUTO_INCREMENT,
    id_session VARCHAR(100),
    id_produk INT,
    nama_produk VARCHAR(255),
    harga INT,
    jumlah INT,
    subtotal INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)");

// CEK TABEL DETAIL_TRANSAKSI
$check_detail = $db->query("SHOW TABLES LIKE 'detail_transaksi'")->rowCount();
if($check_detail == 0) {
    // BUAT TABEL DETAIL_TRANSAKSI JIKA BELUM ADA
    $db->exec("CREATE TABLE detail_transaksi (
        id_detail INT PRIMARY KEY AUTO_INCREMENT,
        id_transaksi INT,
        kode_transaksi VARCHAR(50),
        id_produk INT,
        nama_produk VARCHAR(255),
        harga INT,
        jumlah INT,
        subtotal INT,
        tanggal DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
}

// ========== PROSES TAMBAH KE KERANJANG ==========
if(isset($_POST['tambah_keranjang'])) {
    $id_produk = $_POST['id_produk'];
    $jumlah = 1;
    
    // AMBIL DATA PRODUK & CEK STOK
    $sql_produk = "SELECT * FROM produk WHERE id_produk = ?";
    $stmt_produk = $db->prepare($sql_produk);
    $stmt_produk->execute([$id_produk]);
    $produk = $stmt_produk->fetch();
    
    if($produk) {
        // CEK STOK TERSEDIA
        if($produk['stok'] <= 0) {
            echo "<script>alert('❌ Stok " . $produk['nama_produk'] . " habis!');</script>";
            header("Location: index.php?page=jual");
            exit();
        }
        
        // CEK APAKAH SUDAH ADA DI KERANJANG
        $sql_cek = "SELECT * FROM keranjang_temp WHERE id_produk = ? AND id_session = ?";
        $stmt_cek = $db->prepare($sql_cek);
    $stmt_cek->execute([$id_produk, session_id()]);
        $item_keranjang = $stmt_cek->fetch();
        
        if($stmt_cek->rowCount() > 0) {
            // CEK STOK LAGI SEBELUM UPDATE
            $total_di_keranjang = $item_keranjang['jumlah'] + 1;
            if($total_di_keranjang > $produk['stok']) {
                echo "<script>alert('❌ Stok " . $produk['nama_produk'] . " tidak cukup!\\nStok tersedia: " . $produk['stok'] . "');</script>";
                header("Location: index.php?page=jual");
                exit();
            }
            
            // UPDATE JUMLAH
            $sql_update = "UPDATE keranjang_temp SET 
                          jumlah = jumlah + 1, 
                          subtotal = (harga * (jumlah + 1)) 
                          WHERE id_produk = ? AND id_session = ?";
            $stmt_update = $db->prepare($sql_update);
            $stmt_update->execute([$id_produk, session_id()]);
        } else {
            // TAMBAH BARU
            $sql_insert = "INSERT INTO keranjang_temp 
                          (id_session, id_produk, nama_produk, harga, jumlah, subtotal) 
                          VALUES (?, ?, ?, ?, ?, ?)";
            $stmt_insert = $db->prepare($sql_insert);
            $stmt_insert->execute([
                session_id(),
                $id_produk,
                $produk['nama_produk'],
                $produk['harga_jual'],
                1,
                $produk['harga_jual']
            ]);
        }
    }
    header("Location: index.php?page=jual");
    exit();
}

// ========== PROSES UPDATE JUMLAH ==========
if(isset($_POST['update_jumlah'])) {
    $id_temp = $_POST['id_temp'];
    $jumlah = $_POST['jumlah'];
    
    // AMBIL DATA ITEM DULU UNTUK CEK STOK
    $sql_item = "SELECT kt.*, p.stok FROM keranjang_temp kt 
                 JOIN produk p ON kt.id_produk = p.id_produk 
                 WHERE kt.id_temp = ?";
    $stmt_item = $db->prepare($sql_item);
    $stmt_item->execute([$id_temp]);
    $item = $stmt_item->fetch();
    
    if($item) {
        // CEK STOK TERSEDIA
        if($jumlah > $item['stok']) {
            echo "<script>alert('❌ Stok " . $item['nama_produk'] . " tidak cukup!\\nStok tersedia: " . $item['stok'] . "');</script>";
            header("Location: index.php?page=jual");
            exit();
        }
        
        // UPDATE JUMLAH
        $sql = "UPDATE keranjang_temp SET 
                jumlah = ?, 
                subtotal = (harga * ?) 
                WHERE id_temp = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$jumlah, $jumlah, $id_temp]);
    }
    
    header("Location: index.php?page=jual");
    exit();
}

// ========== PROSES HAPUS ITEM ==========
if(isset($_GET['hapus_item'])) {
    $sql = "DELETE FROM keranjang_temp WHERE id_temp = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$_GET['hapus_item']]);
    
    header("Location: index.php?page=jual");
    exit();
}

// ========== PROSES RESET KERANJANG ==========
if(isset($_GET['reset_keranjang'])) {
    $sql = "DELETE FROM keranjang_temp WHERE id_session = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([session_id()]);
    
    header("Location: index.php?page=jual");
    exit();
}

// ========== CEK TABEL TRANSAKSI1 ==========
$check = $db->query("SHOW TABLES LIKE 'transaksi1'")->rowCount();
if($check == 0) {
    die("<div style='background:#fff3cd;color:#856404;padding:20px;border-radius:5px;'>
            <h3>⚠️ TABEL TIDAK DITEMUKAN</h3>
            <p>Tabel <strong>transaksi1</strong> tidak ada di database <strong>db_furniture</strong></p>
            <p>Silahkan buat tabel terlebih dahulu:</p>
            <pre style='background:#f8f9fa;padding:10px;border-radius:3px;'>
CREATE TABLE transaksi1 (
    id_transaksi INT PRIMARY KEY AUTO_INCREMENT,
    kode_transaksi VARCHAR(50) UNIQUE,
    total_bayar INT,
    uang_dibayar INT,
    kembalian INT,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP
)</pre>
         </div>");
}

// ========== PROSES BAYAR KE TRANSAKSI1 & DETAIL_TRANSAKSI ==========
if(isset($_POST['proses_bayar'])) {
    $total = (int)$_POST['total'];
    $bayar_input = $_POST['bayar'];
    
    // HAPUS FORMAT RUPIAH
    $bayar = (int)preg_replace('/[^0-9]/', '', $bayar_input);
    $kembali = $bayar - $total;
    
    if($kembali < 0) {
        echo "<script>alert('UANG KURANG! Masih kurang: Rp " . number_format(abs($kembali)) . "');</script>";
    } else {
        // GENERATE KODE
        $kode = 'TRX-' . date('YmdHis') . rand(100, 999);
        
        // MULAI TRANSACTION UNTUK DATA CONSISTENCY
        $db->beginTransaction();
        
        try {
            // 1. INSERT KE TRANSAKSI1
            $sql = "INSERT INTO transaksi1 (kode_transaksi, total_bayar, uang_dibayar, kembalian) 
                    VALUES (?, ?, ?, ?)";
            $stmt = $db->prepare($sql);
            $stmt->execute([$kode, $total, $bayar, $kembali]);
            
            // AMBIL ID TRANSAKSI YANG BARU DIBUAT
            $id_transaksi = $db->lastInsertId();
            
            // 2. AMBIL DATA KERANJANG
            $sql_keranjang = "SELECT * FROM keranjang_temp WHERE id_session = ?";
            $stmt_keranjang = $db->prepare($sql_keranjang);
            $stmt_keranjang->execute([session_id()]);
            $items_keranjang = $stmt_keranjang->fetchAll(PDO::FETCH_ASSOC);
            
            // 3. INSERT SETIAP ITEM KE DETAIL_TRANSAKSI DAN UPDATE STOK
            foreach($items_keranjang as $item) {
                // INSERT KE DETAIL_TRANSAKSI
                $sql_detail = "INSERT INTO detail_transaksi 
                              (id_transaksi, kode_transaksi, id_produk, nama_produk, harga, jumlah, subtotal) 
                              VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt_detail = $db->prepare($sql_detail);
                $stmt_detail->execute([
                    $id_transaksi,
                    $kode,
                    $item['id_produk'],
                    $item['nama_produk'],
                    $item['harga'],
                    $item['jumlah'],
                    $item['subtotal']
                ]);
                
                // UPDATE STOK PRODUK
                $sql_update_stok = "UPDATE produk SET stok = stok - ? WHERE id_produk = ?";
                $stmt_update_stok = $db->prepare($sql_update_stok);
                $stmt_update_stok->execute([$item['jumlah'], $item['id_produk']]);
            }
            
            // 4. HAPUS KERANJANG_TEMP
            $sql_hapus_keranjang = "DELETE FROM keranjang_temp WHERE id_session = ?";
            $stmt_hapus_keranjang = $db->prepare($sql_hapus_keranjang);
            $stmt_hapus_keranjang->execute([session_id()]);
            
            // COMMIT SEMUA PERUBAHAN
            $db->commit();
            
            // TAMPILKAN ALERT SUKSES
            echo "<script>
                    alert('✅ TRANSAKSI BERHASIL!\\\\nKode: $kode\\\\nTotal: Rp " . number_format($total) . "\\\\nBayar: Rp " . number_format($bayar) . "\\\\nKembali: Rp " . number_format($kembali) . "');
                    window.location.href = 'index.php?page=jual&success=1&kode=$kode&total=$total&bayar=$bayar&kembali=$kembali';
                  </script>";
            exit();
            
        } catch(Exception $e) {
            // ROLLBACK JIKA ADA ERROR
            $db->rollBack();
            echo "<script>alert('❌ GAGAL PROSES TRANSAKSI!\\\\nError: " . $e->getMessage() . "');</script>";
        }
    }
}

// ========== AMBIL DATA DARI DATABASE ==========
// PRODUK
$produk_dari_db = $db->query("SELECT * FROM produk ORDER BY nama_produk ASC")->fetchAll(PDO::FETCH_ASSOC);

// KERANJANG
$keranjang_items = $db->prepare("SELECT * FROM keranjang_temp WHERE id_session = ? ORDER BY created_at DESC");
$keranjang_items->execute([session_id()]);
$keranjang = $keranjang_items->fetchAll(PDO::FETCH_ASSOC);

// HITUNG TOTAL KERANJANG
$total_keranjang = 0;
$total_items = 0;
foreach($keranjang as $item) {
    $total_keranjang += $item['subtotal'];
    $total_items += $item['jumlah'];
}

// RIWAYAT TRANSAKSI
$riwayat = $db->query("SELECT * FROM transaksi1 ORDER BY tanggal DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);

// AMBIL 5 DATA DETAIL TRANSAKSI TERBARU BERDASARKAN TANGGAL TRANSAKSI
$detail_contoh = $db->query("
    SELECT dt.*, t.tanggal as tanggal_transaksi 
    FROM detail_transaksi dt 
    LEFT JOIN transaksi1 t ON dt.id_transaksi = t.id_transaksi 
    ORDER BY t.tanggal DESC, dt.tanggal DESC 
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir - Transaksi1 & Detail Transaksi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3a0ca3;
            --success: #06d6a0;
            --danger: #ef476f;
            --warning: #ffd166;
            --info: #118ab2;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border-left: 5px solid var(--primary);
        }
        
        .header h1 {
            color: var(--primary);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .header h1 i {
            color: var(--secondary);
        }
        
        .header .subtitle {
            color: #666;
            margin-top: 10px;
            font-size: 1.1rem;
        }
        
        .header-actions {
            margin-top: 15px;
            display: flex;
            gap: 10px;
        }
        
        .btn-header {
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }
        
        .btn-laporan {
            background: var(--info);
            color: white;
        }
        
        .btn-kasir {
            background: var(--success);
            color: white;
        }
        
        .grid {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 25px;
            margin-bottom: 25px;
        }
        
        .card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .card-header {
            background: var(--primary);
            color: white;
            padding: 20px;
            font-size: 1.3rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .card-body {
            padding: 25px;
        }
        
        .produk-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .produk-item {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .produk-item:hover {
            background: #e9ecef;
            border-color: var(--primary);
            transform: translateX(5px);
        }
        
        .produk-info h4 {
            margin: 0;
            color: var(--primary);
        }
        
        .produk-info p {
            margin: 5px 0 0;
            color: #666;
            font-size: 0.9rem;
        }
        
        .stok-info {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 0.8rem;
            margin-top: 3px;
        }
        
        .stok-aman {
            background: #d4edda;
            color: #155724;
        }
        
        .btn-tambah {
            background: var(--success);
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            cursor: pointer;
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }
        
        .btn-tambah:hover {
            background: #05b586;
            transform: scale(1.1);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 0 1px #e9ecef;
        }
        
        th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #e9ecef;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #e9ecef;
        }
        
        tr:hover td {
            background: #f8f9fa;
        }
        
        .btn-qty {
            background: #6c757d;
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            cursor: pointer;
            font-size: 1rem;
        }
        
        .btn-hapus {
            background: var(--danger);
            color: white;
            border: none;
            border-radius: 5px;
            padding: 8px 15px;
            cursor: pointer;
            font-size: 0.9rem;
        }
        
        .btn-hapus:hover {
            background: #d63384;
        }
        
        .total-section {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin: 25px 0;
        }
        
        .total-display {
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            margin: 10px 0;
        }
        
        .pembayaran-form {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #495057;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }
        
        .btn-bayar {
            background: linear-gradient(135deg, var(--success), #06b48a);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 18px;
            font-size: 1.2rem;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }
        
        .btn-bayar:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(6, 214, 160, 0.3);
        }
        
        .riwayat-section {
            margin-top: 40px;
        }
        
        .alert {
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 5px solid #28a745;
        }
        
        .db-info {
            background: #e7f3ff;
            color: #004085;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 5px solid #004085;
        }
        
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .badge-info {
            background: var(--info);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- INFO DATABASE -->
        <div class="db-info">
            <i class="fas fa-database"></i> 
            Terhubung ke: <strong>db_furniture</strong>
            | Tabel: <strong>transaksi1 & detail_transaksi</strong>
            <span style="float: right;">
                <i class="fas fa-shopping-cart"></i> <?php echo $total_items; ?> item
            </span>
        </div>
        
        <!-- HEADER -->
        <div class="header">
            <h1>
                <i class="fas fa-cash-register"></i>
                KASIR MULTI PRODUK
            </h1>
            
            <div class="header-actions">
                <a href="index.php?page=laporan" class="btn-header btn-laporan">
                    <i class="fas fa-chart-bar"></i> Lihat Laporan
                </a>
                <a href="index.php?page=jual" class="btn-header btn-kasir">
                    <i class="fas fa-redo"></i> Refresh
                </a>
            </div>
        </div>
        
        <!-- ALERT SUKSES -->
        <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle fa-2x"></i>
            <div>
                <h3>✅ TRANSAKSI BERHASIL!</h3>
                <p>Kode: <strong><?php echo $_GET['kode'] ?? ''; ?></strong></p>
                <p>Total: Rp <?php echo number_format($_GET['total'] ?? 0); ?></p>
                <p>Bayar: Rp <?php echo number_format($_GET['bayar'] ?? 0); ?></p>
                <p>Kembali: Rp <?php echo number_format($_GET['kembali'] ?? 0); ?></p>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="grid">
            <!-- PANEL KIRI: PRODUK -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-boxes"></i>
                    DAFTAR PRODUK
                </div>
                <div class="card-body">
                    <div class="produk-list">
                        <?php if(count($produk_dari_db) > 0): ?>
                            <?php foreach($produk_dari_db as $produk): ?>
                                <form method="POST" action="" style="margin: 0;">
                                    <input type="hidden" name="tambah_keranjang" value="1">
                                    <input type="hidden" name="id_produk" value="<?php echo $produk['id_produk']; ?>">
                                    
                                    <div class="produk-item" onclick="this.closest('form').submit()">
                                        <div class="produk-info">
                                            <h4><?php echo htmlspecialchars($produk['nama_produk']); ?></h4>
                                            <p>Rp <?php echo number_format($produk['harga_jual']); ?> 
                                            <span class="stok-info stok-aman">
                                                Stok: <?php echo $produk['stok']; ?>
                                            </span></p>
                                        </div>
                                        <button type="submit" class="btn-tambah">+</button>
                                    </div>
                                </form>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div style="text-align: center; padding: 20px; color: #666;">
                                <i class="fas fa-box-open fa-2x"></i><br>
                                Tidak ada produk
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- PANEL KANAN: KERANJANG -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-shopping-cart"></i>
                    KERANJANG BELANJA
                    <span class="badge badge-info" style="margin-left: auto;">
                        <?php echo $total_items; ?> item
                    </span>
                    <?php if(count($keranjang) > 0): ?>
                    <a href="index.php?page=jual&reset_keranjang=1" 
                       class="btn-hapus" 
                       style="margin-left: 10px;"
                       onclick="return confirm('Reset semua keranjang?')">
                        Reset
                    </a>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <table>
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($keranjang) > 0): ?>
                                <?php foreach($keranjang as $item): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($item['nama_produk']); ?></strong><br>
                                        <small style="color: #666;">ID: <?php echo $item['id_produk']; ?></small>
                                    </td>
                                    <td>Rp <?php echo number_format($item['harga']); ?></td>
                                    <td>
                                        <form method="POST" action="" style="display: inline-flex; align-items: center; gap: 5px;">
                                            <input type="hidden" name="update_jumlah" value="1">
                                            <input type="hidden" name="id_temp" value="<?php echo $item['id_temp']; ?>">
                                            <input type="number" name="jumlah" value="<?php echo $item['jumlah']; ?>" 
                                                   min="1" max="99" style="width: 60px; padding: 5px;" 
                                                   onchange="this.form.submit()">
                                        </form>
                                    </td>
                                    <td style="font-weight: bold; color: var(--primary);">
                                        Rp <?php echo number_format($item['subtotal']); ?>
                                    </td>
                                    <td>
                                        <a href="index.php?page=jual&hapus_item=<?php echo $item['id_temp']; ?>" 
                                           class="btn-hapus"
                                           onclick="return confirm('Hapus item?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 40px; color: #999;">
                                        <i class="fas fa-shopping-cart fa-3x" style="color: #e9ecef;"></i><br>
                                        <h4 style="margin: 15px 0 10px;">Keranjang kosong</h4>
                                        <p>Klik produk di panel kiri untuk menambahkan</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    
                    <?php if(count($keranjang) > 0): ?>
                    <div class="total-section">
                        <div style="text-align: center;">
                            <div style="font-size: 1.2rem; opacity: 0.9;">TOTAL PEMBAYARAN</div>
                            <div class="total-display">Rp <?php echo number_format($total_keranjang); ?></div>
                            <div style="font-size: 1rem; opacity: 0.8;"><?php echo $total_items; ?> item</div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <?php if(count($keranjang) > 0): ?>
        <!-- FORM PEMBAYARAN -->
        <div class="pembayaran-form">
            <h3 style="margin-bottom: 25px; color: var(--primary);">
                <i class="fas fa-credit-card"></i> PEMBAYARAN
            </h3>
            
            <form method="POST" id="formBayar">
                <input type="hidden" name="total" id="total_hidden" value="<?php echo $total_keranjang; ?>">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="total">Total Bayar</label>
                        <input type="text" id="total" class="form-control" 
                               value="Rp <?php echo number_format($total_keranjang); ?>" readonly 
                               style="background: #f8f9fa; font-weight: bold; color: var(--primary);">
                    </div>
                    
                    <div class="form-group">
                        <label for="bayar">Uang Diberikan</label>
                        <input type="text" id="bayar" name="bayar" class="form-control" 
                               placeholder="0" required 
                               oninput="hitungKembali()" autocomplete="off">
                    </div>
                    
                    <div class="form-group">
                        <label for="kembali">Kembalian</label>
                        <input type="text" id="kembali" name="kembali" class="form-control" readonly
                               style="font-weight: bold; color: var(--success);">
                        <small id="kembali-info" style="color: #666;"></small>
                    </div>
                </div>
                
                <input type="hidden" name="proses_bayar" value="1">
                
                <button type="submit" class="btn-bayar">
                    <i class="fas fa-check-circle"></i>
                    PROSES PEMBAYARAN
                </button>
            </form>
        </div>
        <?php endif; ?>
        
        <!-- RIWAYAT TRANSAKSI -->
        <div class="riwayat-section">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-history"></i>
                    RIWAYAT TRANSAKSI TERAKHIR
                </div>
                <div class="card-body">
                    <?php if(count($riwayat) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Kode Transaksi</th>
                                <th>Total</th>
                                <th>Bayar</th>
                                <th>Kembali</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($riwayat as $index => $trans): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td>
                                    <strong><?php echo $trans['kode_transaksi']; ?></strong><br>
                                    <small>ID: <?php echo $trans['id_transaksi']; ?></small>
                                </td>
                                <td>Rp <?php echo number_format($trans['total_bayar']); ?></td>
                                <td>Rp <?php echo number_format($trans['uang_dibayar']); ?></td>
                                <td style="color: var(--success); font-weight: bold;">
                                    Rp <?php echo number_format($trans['kembalian']); ?>
                                </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($trans['tanggal'])); ?></td>
                                <td>
                                    <a href="detail_transaksi.php?id=<?php echo $trans['id_transaksi']; ?>" 
                                       style="background: var(--info); color: white; padding: 5px 10px; border-radius: 5px; text-decoration: none; font-size: 0.8rem;">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <div style="text-align: center; padding: 40px; color: #999;">
                        <i class="fas fa-receipt fa-3x" style="color: #e9ecef;"></i><br>
                        <h4 style="margin: 15px 0 10px;">Belum ada transaksi</h4>
                        <p>Lakukan pembayaran pertama Anda</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- INFO DETAIL TRANSAKSI (5 TERBARU) -->
            <?php if(count($detail_contoh) > 0): ?>
            <div class="card" style="margin-top: 20px;">
                <div class="card-header" style="background: var(--info);">
                    <i class="fas fa-list"></i>
                    DETAIL TRANSAKSI (5 Terbaru)
                </div>
                <div class="card-body">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode Transaksi</th>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($detail_contoh as $detail): ?>
                            <tr>
                                <td><?php echo $detail['kode_transaksi']; ?></td>
                                <td><?php echo $detail['nama_produk']; ?></td>
                                <td>Rp <?php echo number_format($detail['harga']); ?></td>
                                <td><?php echo $detail['jumlah']; ?></td>
                                <td>Rp <?php echo number_format($detail['subtotal']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($detail['tanggal_transaksi'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
    function formatRupiah(angka) {
        return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
    
    function hapusFormatRupiah(rupiah) {
        return parseInt(rupiah.replace(/[^0-9]/g, ''));
    }
    
    function hitungKembali() {
        const total = <?php echo $total_keranjang; ?>;
        const bayarInput = document.getElementById('bayar');
        const kembaliInput = document.getElementById('kembali');
        const kembaliInfo = document.getElementById('kembali-info');
        
        // AMBIL NILAI NUMERIK DARI INPUT BAYAR
        let bayarValue = bayarInput.value;
        const bayar = hapusFormatRupiah(bayarValue);
        const kembali = bayar - total;
        
        // FORMAT INPUT BAYAR SAAT DIKETIK
        if(bayar > 0) {
            bayarInput.value = 'Rp ' + formatRupiah(bayar);
        }
        
        // TAMPILKAN KEMBALIAN
        if(bayar > 0) {
            if(kembali < 0) {
                kembaliInput.value = 'Kurang: Rp ' + formatRupiah(Math.abs(kembali));
                kembaliInput.style.color = 'var(--danger)';
                kembaliInfo.textContent = 'Uang yang diberikan kurang';
                kembaliInfo.style.color = 'var(--danger)';
            } else {
                kembaliInput.value = 'Rp ' + formatRupiah(kembali);
                kembaliInput.style.color = 'var(--success)';
                kembaliInfo.textContent = 'Kembalian yang harus diberikan';
                kembaliInfo.style.color = 'var(--success)';
            }
        } else {
            kembaliInput.value = '';
            kembaliInfo.textContent = '';
        }
    }
    
    // VALIDASI FORM
    document.getElementById('formBayar')?.addEventListener('submit', function(e) {
        const total = <?php echo $total_keranjang; ?>;
        const bayarInput = document.getElementById('bayar');
        const bayar = hapusFormatRupiah(bayarInput.value);
        const kembali = bayar - total;
        
        if(bayar <= 0) {
            alert('Masukkan jumlah pembayaran!');
            bayarInput.focus();
            e.preventDefault();
            return false;
        }
        
        if(kembali < 0) {
            alert('Uang masih kurang Rp ' + formatRupiah(Math.abs(kembali)));
            bayarInput.focus();
            e.preventDefault();
            return false;
        }
        
        const konfirmasi = confirm(
            '💰 KONFIRMASI PEMBAYARAN\n' +
            '========================\n' +
            'Total   : Rp ' + formatRupiah(total) + '\n' +
            'Bayar   : Rp ' + formatRupiah(bayar) + '\n' +
            'Kembali : Rp ' + formatRupiah(kembali) + '\n' +
            '========================\n' +
            'Lanjutkan pembayaran?'
        );
        
        if(!konfirmasi) {
            e.preventDefault();
            return false;
        }
        
        // LOADING STATE
        const btn = this.querySelector('.btn-bayar');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
        btn.disabled = true;
    });
    
    // FOCUS PADA INPUT BAYAR SAAT HALAMAN DIMUAT
    document.addEventListener('DOMContentLoaded', function() {
        const bayarInput = document.getElementById('bayar');
        if(bayarInput) {
            bayarInput.focus();
        }
    });
    </script>
</body>
</html>