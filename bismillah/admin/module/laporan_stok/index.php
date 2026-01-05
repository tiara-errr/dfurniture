<?php
session_start();

// ========== TAMPILKAN SEMUA ERROR ==========
error_reporting(E_ALL);
ini_set('display_errors', 1);

// KONEKSI DATABASE
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'db_furniture';

try {
    $db = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("<div style='background:#f8d7da;color:#721c24;padding:20px;border-radius:5px;'>
            <h3>❌ DATABASE ERROR</h3>
            <p>Gagal koneksi ke database: <strong>db_furniture</strong></p>
            <p><strong>Error:</strong> " . $e->getMessage() . "</p>
         </div>");
}

// ========== AMBIL DATA STOK ==========
$sql = "SELECT * FROM produk ORDER BY nama_produk ASC";
$result = $db->query($sql);

// PERBAIKAN: Inisialisasi dengan array kosong jika tidak ada data
$produk = [];
if ($result) {
    $produk = $result->fetchAll();
}

// Hitung statistik dengan PERBAIKAN ERROR
$total_produk = count($produk);
$total_stok = 0;
$total_nilai_stok = 0;
$produk_habis = 0;
$produk_rendah = 0;

// PERBAIKAN: Loop hanya jika $produk adalah array dan tidak kosong
if (is_array($produk) && !empty($produk)) {
    foreach ($produk as $key => $p) {
        // PERBAIKAN: Konversi ke integer dan beri nilai default
        $stok = isset($p['stok']) ? (int)$p['stok'] : 0;
        $harga_jual = isset($p['harga_jual']) ? (int)$p['harga_jual'] : 0;
        $harga_beli = isset($p['harga_beli']) ? (int)$p['harga_beli'] : 0;
        
        // Hitung statistik
        $total_stok += $stok;
        $nilai_stok = $harga_jual * $stok;
        $total_nilai_stok += $nilai_stok;
        
        // Hitung status stok
        if ($stok == 0) {
            $produk_habis++;
        } elseif ($stok <= 5) {
            $produk_rendah++;
        }
        
        // PERBAIKAN: Tambahkan nilai yang sudah dihitung ke array
        $produk[$key]['stok_int'] = $stok;
        $produk[$key]['harga_jual_int'] = $harga_jual;
        $produk[$key]['harga_beli_int'] = $harga_beli;
        $produk[$key]['nilai_stok'] = $nilai_stok;
    }
}

// Ambil produk terlaris dari detail_transaksi
$produk_terlaris = [];
try {
    $sql_terlaris = "SELECT p.id_produk, p.nama_produk, p.stok,
                            COALESCE(SUM(dt.jumlah), 0) as total_terjual
                     FROM produk p
                     LEFT JOIN detail_transaksi dt ON p.id_produk = dt.id_produk
                     GROUP BY p.id_produk, p.nama_produk, p.stok
                     ORDER BY total_terjual DESC
                     LIMIT 5";
    $result_terlaris = $db->query($sql_terlaris);
    if ($result_terlaris) {
        $produk_terlaris = $result_terlaris->fetchAll();
    }
} catch (Exception $e) {
    // Jika tabel detail_transaksi belum ada, tidak masalah
}

// Filter stok rendah dengan PERBAIKAN
$stok_rendah_list = [];
if (is_array($produk) && !empty($produk)) {
    foreach ($produk as $p) {
        if (isset($p['stok_int']) && $p['stok_int'] <= 5) {
            $stok_rendah_list[] = $p;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Stok Produk</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: #f0f2f5;
            padding: 20px;
            color: #333;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            border-left: 5px solid #4361ee;
        }
        
        .header h1 {
            color: #4361ee;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .header p {
            color: #666;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card.total { border-top: 4px solid #4361ee; }
        .stat-card.stok { border-top: 4px solid #06d6a0; }
        .stat-card.habis { border-top: 4px solid #ef476f; }
        .stat-card.rendah { border-top: 4px solid #ffd166; }
        
        .stat-icon {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        
        .stat-number {
            font-size: 28px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }
        
        .warning-box {
            background: #fff3cd;
            border: 1px solid #ffd166;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
        }
        
        .warning-box h3 {
            color: #856404;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .warning-items {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }
        
        .warning-item {
            background: white;
            padding: 8px 15px;
            border-radius: 20px;
            border: 1px solid #ffd166;
            font-size: 0.9rem;
        }
        
        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            margin: 25px 0;
        }
        
        th {
            background: #4361ee;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }
        
        .badge-success { 
            background: #d4edda; 
            color: #155724; 
        }
        
        .badge-warning { 
            background: #fff3cd; 
            color: #856404; 
        }
        
        .badge-danger { 
            background: #f8d7da; 
            color: #721c24; 
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: #4361ee;
            color: white;
        }
        
        .btn-primary:hover {
            background: #3a56d4;
        }
        
        .btn-print {
            background: #06d6a0;
            color: white;
            float: right;
        }
        
        .btn-print:hover {
            background: #05c190;
        }
        
        .footer {
            text-align: center;
            margin-top: 40px;
            color: #666;
            font-size: 14px;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .no-data {
            text-align: center;
            padding: 50px;
            color: #666;
        }
        
        .no-data i {
            font-size: 3rem;
            color: #e9ecef;
            margin-bottom: 20px;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        
        @media print {
            .no-print { display: none !important; }
            body { background: white; padding: 0; }
            .btn-print { display: none; }
            .warning-box { display: none; }
            .action-buttons { display: none; }
            th { background: #ddd !important; color: black !important; }
            .stat-card { box-shadow: none !important; }
            .footer { box-shadow: none !important; }
        }
        
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            th, td {
                padding: 10px;
                font-size: 14px;
            }
            
            .header {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- HEADER -->
        <div class="header">
            <h1>
                <i class="fas fa-boxes-stacked"></i>
                LAPORAN STOK PRODUK
            </h1>
            <p>Database: <strong>db_furniture</strong> | Tanggal: <?php echo date('d/m/Y H:i'); ?></p>
        </div>
        
        <!-- STATISTIK -->
        <div class="stats-grid">
            <div class="stat-card total">
                <div class="stat-icon">
                    <i class="fas fa-box-open" style="color: #4361ee;"></i>
                </div>
                <div class="stat-number"><?php echo $total_produk; ?></div>
                <div class="stat-label">Total Produk</div>
            </div>
            
            <div class="stat-card stok">
                <div class="stat-icon">
                    <i class="fas fa-cubes" style="color: #06d6a0;"></i>
                </div>
                <div class="stat-number"><?php echo number_format($total_stok); ?></div>
                <div class="stat-label">Total Stok</div>
            </div>
            
            <div class="stat-card habis">
                <div class="stat-icon">
                    <i class="fas fa-times-circle" style="color: #ef476f;"></i>
                </div>
                <div class="stat-number"><?php echo $produk_habis; ?></div>
                <div class="stat-label">Stok Habis</div>
            </div>
            
            <div class="stat-card rendah">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-triangle" style="color: #ffd166;"></i>
                </div>
                <div class="stat-number"><?php echo $produk_rendah; ?></div>
                <div class="stat-label">Stok Rendah</div>
            </div>
        </div>
        
        <!-- PERINGATAN STOK RENDAH -->
        <?php if(count($stok_rendah_list) > 0): ?>
        <div class="warning-box no-print">
            <h3>
                <i class="fas fa-exclamation-triangle"></i>
                PERINGATAN STOK RENDAH
            </h3>
            <p>Produk berikut membutuhkan perhatian khusus:</p>
            <div class="warning-items">
                <?php foreach($stok_rendah_list as $p): ?>
                <div class="warning-item">
                    <strong><?php echo htmlspecialchars($p['nama_produk']); ?></strong>
                    - Stok: <?php echo $p['stok_int']; ?> unit
                    <?php if($p['stok_int'] == 0): ?>
                        <span class="badge badge-danger">HABIS</span>
                    <?php else: ?>
                        <span class="badge badge-warning">RENDAH</span>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- TOMBOL PRINT -->
        <div class="no-print">
            <button onclick="window.print()" class="btn btn-print">
                <i class="fas fa-print"></i> Cetak Laporan
            </button>
        </div>
        
        <!-- TABEL STOK -->
        <table>
            <thead>
                <tr>
                    <th width="50">#</th>
                    <th>NAMA PRODUK</th>
                    <th>HARGA BELI</th>
                    <th>HARGA JUAL</th>
                    <th>STOK</th>
                    <th>STATUS</th>
                    <th>NILAI STOK</th>
                    <th class="no-print">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php if($total_produk > 0): ?>
                    <?php foreach($produk as $index => $p): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($p['nama_produk']); ?></strong><br>
                            <small style="color: #666;">ID: <?php echo $p['id_produk']; ?></small>
                        </td>
                        <td>
                            <?php if(isset($p['harga_beli_int']) && $p['harga_beli_int'] > 0): ?>
                                Rp <?php echo number_format($p['harga_beli_int']); ?>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td style="font-weight: bold; color: #4361ee;">
                            <?php if(isset($p['harga_jual_int'])): ?>
                                Rp <?php echo number_format($p['harga_jual_int']); ?>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td style="font-weight: bold; font-size: 16px;">
                            <?php echo isset($p['stok_int']) ? $p['stok_int'] : 0; ?> unit
                        </td>
                        <td>
                            <?php 
                            $stok = isset($p['stok_int']) ? $p['stok_int'] : 0;
                            if($stok == 0): ?>
                                <span class="badge badge-danger">HABIS</span>
                            <?php elseif($stok <= 5): ?>
                                <span class="badge badge-warning">RENDAH</span>
                            <?php else: ?>
                                <span class="badge badge-success">AMAN</span>
                            <?php endif; ?>
                        </td>
                        <td style="font-weight: bold; color: #06d6a0;">
                            <?php if(isset($p['nilai_stok'])): ?>
                                Rp <?php echo number_format($p['nilai_stok']); ?>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td class="no-print">
                            <div class="action-buttons">
                                <button onclick="editStok(<?php echo $p['id_produk']; ?>)" 
                                        class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="lihatDetail(<?php echo $p['id_produk']; ?>)" 
                                        class="btn" style="background: #6c757d; color: white; padding: 5px 10px; font-size: 12px;">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <!-- TOTAL -->
                    <tr style="background: #f8f9fa; font-weight: bold;">
                        <td colspan="4">TOTAL</td>
                        <td><?php echo number_format($total_stok); ?> unit</td>
                        <td></td>
                        <td>Rp <?php echo number_format($total_nilai_stok); ?></td>
                        <td class="no-print"></td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="no-data">
                            <i class="fas fa-box-open"></i>
                            <h3>Tidak ada data produk</h3>
                            <p>Belum ada produk yang ditambahkan ke sistem</p>
                            <a href="index.php?page=tambah_produk" class="btn btn-primary" style="margin-top: 15px;">
                                <i class="fas fa-plus"></i> Tambah Produk Pertama
                            </a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
       
        <!-- FOOTER -->
        <div class="footer">
            <p>
                <i class="fas fa-info-circle"></i>
                Laporan stok dihasilkan pada <?php echo date('d/m/Y H:i:s'); ?>
            </p>
            <p style="margin-top: 10px; font-size: 16px; font-weight: bold; color: #4361ee;">
                Total Nilai Stok: <strong>Rp <?php echo number_format($total_nilai_stok); ?></strong>
            </p>
            <p style="color: #999; margin-top: 10px;">
                Sistem Manajemen Stok - Furniture Store
            </p>
        </div>
    </div>

    <script>
    // Fungsi untuk edit stok
    function editStok(id) {
        const jumlah = prompt('Masukkan jumlah stok baru:');
        if(jumlah !== null && jumlah !== '') {
            const jumlahInt = parseInt(jumlah);
            if(!isNaN(jumlahInt) && jumlahInt >= 0) {
                window.location.href = `update_stok.php?id=${id}&jumlah=${jumlahInt}`;
            } else {
                alert('Masukkan angka yang valid!');
            }
        }
    }
    
    // Fungsi untuk lihat detail
    function lihatDetail(id) {
        window.location.href = `detail_produk.php?id=${id}`;
    }
    
    // Fungsi untuk print
    function printLaporan() {
        window.print();
    }
    
    // Warna baris berdasarkan stok
    document.addEventListener('DOMContentLoaded', function() {
        const rows = document.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const stokCell = row.querySelector('td:nth-child(5)');
            if(stokCell) {
                const stokText = stokCell.textContent.trim();
                const stok = parseInt(stokText);
                if(!isNaN(stok)) {
                    if(stok === 0) {
                        row.style.backgroundColor = '#fff5f5';
                    } else if(stok <= 5) {
                        row.style.backgroundColor = '#fff9e6';
                    }
                }
            }
        });
    });
    
    // Auto refresh setiap 3 menit
    setTimeout(function() {
        if(!window.location.href.includes('print')) {
            window.location.reload();
        }
    }, 180000);
    
    // Konfirmasi sebelum refresh
    window.addEventListener('beforeunload', function(e) {
        if(document.querySelector('.warning-box')) {
            e.preventDefault();
            e.returnValue = 'Ada peringatan stok rendah. Pastikan Anda sudah mencatatnya.';
        }
    });
    </script>
</body>
</html>