<?php
session_start();

// KONEKSI DATABASE
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'db_furniture';

try {
    $db = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// AMBIL ID TRANSAKSI
$id = $_GET['id'] ?? 0;

// AMBIL DETAIL TRANSAKSI
$sql = "SELECT * FROM transaksi1 WHERE id_transaksi = ?";
$stmt = $db->prepare($sql);
$stmt->execute([$id]);
$transaksi = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$transaksi) {
    die("Transaksi tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi #<?php echo $transaksi['kode_transaksi']; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .header {
            background: #4361ee;
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .content {
            padding: 30px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .info-item {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .info-label {
            font-weight: 600;
            color: #666;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 1.2rem;
            font-weight: 600;
        }
        
        .back-button {
            display: inline-block;
            background: #4361ee;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 20px;
        }
        
        .print-button {
            background: #06d6a0;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>
                <i class="fas fa-receipt"></i>
                Detail Transaksi
            </h1>
            <p>Kode: <?php echo $transaksi['kode_transaksi']; ?></p>
        </div>
        
        <div class="content">
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Kode Transaksi</div>
                    <div class="info-value"><?php echo $transaksi['kode_transaksi']; ?></div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Tanggal</div>
                    <div class="info-value">
                        <?php echo date('d/m/Y H:i:s', strtotime($transaksi['tanggal'])); ?>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Total Bayar</div>
                    <div class="info-value" style="color: #4361ee;">
                        Rp <?php echo number_format($transaksi['total_bayar']); ?>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Uang Diterima</div>
                    <div class="info-value">
                        Rp <?php echo number_format($transaksi['uang_dibayar']); ?>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Kembalian</div>
                    <div class="info-value" style="color: #06d6a0;">
                        Rp <?php echo number_format($transaksi['kembalian']); ?>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Status</div>
                    <div class="info-value">
                        <span style="color: #06d6a0; font-weight: bold;">
                            <i class="fas fa-check-circle"></i> Sukses
                        </span>
                    </div>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 30px;">
                <button onclick="window.print()" class="print-button">
                    <i class="fas fa-print"></i> Cetak Struk
                </button>
                
                <a href="index.php?page=laporan" class="back-button">
                    <i class="fas fa-arrow-left"></i> Kembali ke Laporan
                </a>
            </div>
        </div>
    </div>
    
    <script>
    // Auto print jika parameter print=1
    if(window.location.search.includes('print=1')) {
        window.print();
    }
    </script>
</body>
</html>