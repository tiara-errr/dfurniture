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

// ========== FUNGSI UNTUK MENGAMBIL DATA LAPORAN ==========

// Ambil semua data transaksi untuk laporan
function getLaporanPenjualan($db, $filter_tanggal = null) {
    $sql = "SELECT * FROM transaksi1";
    
    if ($filter_tanggal) {
        $sql .= " WHERE DATE(tanggal) = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$filter_tanggal]);
    } else {
        $stmt = $db->query($sql);
    }
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Hitung total penjualan
function getTotalPenjualan($db, $filter_tanggal = null) {
    $sql = "SELECT SUM(total_bayar) as total FROM transaksi1";
    
    if ($filter_tanggal) {
        $sql .= " WHERE DATE(tanggal) = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$filter_tanggal]);
    } else {
        $stmt = $db->query($sql);
    }
    
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['total'] ? $result['total'] : 0;
}

// Ambil data transaksi berdasarkan ID
function getTransaksiById($db, $id) {
    $sql = "SELECT * FROM transaksi1 WHERE id_transaksi = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Ambil transaksi hari ini
function getTransaksiHariIni($db) {
    $sql = "SELECT * FROM transaksi1 WHERE DATE(tanggal) = CURDATE()";
    return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

// ========== PROSES FILTER LAPORAN ==========
$filter_tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : null;

// Ambil data transaksi berdasarkan filter
$data_transaksi = getLaporanPenjualan($db, $filter_tanggal);
$total_penjualan = getTotalPenjualan($db, $filter_tanggal);
$jumlah_transaksi = count($data_transaksi);

// Transaksi hari ini
$transaksi_hari_ini = getTransaksiHariIni($db);
$total_hari_ini = getTotalPenjualan($db, date('Y-m-d'));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - Transaksi1</title>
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
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            text-align: center;
            border-top: 5px solid var(--primary);
        }
        
        .stat-card.total {
            border-top-color: var(--success);
        }
        
        .stat-card.hari-ini {
            border-top-color: var(--info);
        }
        
        .stat-card.transaksi {
            border-top-color: var(--warning);
        }
        
        .stat-card.avg {
            border-top-color: var(--secondary);
        }
        
        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 10px 0;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }
        
        .filter-section {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .filter-form {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .form-control {
            padding: 10px 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
        }
        
        .btn {
            padding: 10px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background: var(--secondary);
        }
        
        .btn-success {
            background: var(--success);
            color: white;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        th {
            background: var(--primary);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #e9ecef;
        }
        
        tr:hover td {
            background: #f8f9fa;
        }
        
        .status-success {
            display: inline-block;
            padding: 5px 10px;
            background: #d4edda;
            color: #155724;
            border-radius: 20px;
            font-size: 0.8rem;
        }
        
        .actions {
            display: flex;
            gap: 10px;
        }
        
        .btn-action {
            padding: 5px 10px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 0.8rem;
        }
        
        .btn-view {
            background: var(--info);
            color: white;
        }
        
        .btn-print {
            background: var(--warning);
            color: #333;
        }
        
        .btn-delete {
            background: var(--danger);
            color: white;
        }
        
        .no-data {
            text-align: center;
            padding: 50px;
            color: #666;
        }
        
        .print-section {
            text-align: right;
            margin-bottom: 20px;
        }
        
        .btn-print-all {
            background: var(--primary);
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        @media print {
            .no-print {
                display: none !important;
            }
            
            .print-section {
                display: none;
            }
            
            .filter-section {
                display: none;
            }
            
            .stats-grid {
                display: none;
            }
            
            body {
                background: white;
            }
            
            table {
                box-shadow: none;
            }
            
            th {
                background: #ddd !important;
                color: #000 !important;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- HEADER -->
        <div class="header">
            <h1>
                <i class="fas fa-chart-bar"></i>
                LAPORAN PENJUALAN - TRANSAKSI1
            </h1>
            <p>Data transaksi dari sistem kasir ke tabel transaksi1</p>
        </div>
        
        <!-- STATISTIK -->
        <div class="stats-grid">
            <div class="stat-card total">
                <div class="stat-label">TOTAL PENJUALAN</div>
                <div class="stat-value">Rp <?php echo number_format($total_penjualan); ?></div>
                <div class="stat-label"><?php echo $jumlah_transaksi; ?> Transaksi</div>
            </div>
            
            <div class="stat-card hari-ini">
                <div class="stat-label">PENJUALAN HARI INI</div>
                <div class="stat-value">Rp <?php echo number_format($total_hari_ini); ?></div>
                <div class="stat-label"><?php echo count($transaksi_hari_ini); ?> Transaksi</div>
            </div>
            
            <div class="stat-card transaksi">
                <div class="stat-label">JUMLAH TRANSAKSI</div>
                <div class="stat-value"><?php echo $jumlah_transaksi; ?></div>
                <div class="stat-label">Semua Periode</div>
            </div>
            
            <div class="stat-card avg">
                <div class="stat-label">RATA-RATA/TRANSAKSI</div>
                <div class="stat-value">
                    Rp <?php echo $jumlah_transaksi > 0 ? number_format($total_penjualan / $jumlah_transaksi) : 0; ?>
                </div>
                <div class="stat-label">Per Transaksi</div>
            </div>
        </div>
        
        <!-- FILTER -->
        <div class="filter-section no-print">
            <form method="GET" class="filter-form">
                <input type="hidden" name="page" value="laporan">
                
                <div style="flex: 1;">
                    <label for="tanggal">Filter Tanggal:</label>
                    <input type="date" 
                           id="tanggal" 
                           name="tanggal" 
                           class="form-control"
                           value="<?php echo $filter_tanggal; ?>">
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter"></i> Filter
                </button>
                
                <a href="?page=laporan" class="btn btn-success">
                    <i class="fas fa-sync"></i> Reset Filter
                </a>
            </form>
        </div>
        
        <!-- TOMBOL PRINT -->
        <div class="print-section no-print">
            <button onclick="window.print()" class="btn-print-all">
                <i class="fas fa-print"></i> Cetak Laporan
            </button>
        </div>
        
        <!-- TABEL LAPORAN -->
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Kode Transaksi</th>
                        <th>Total Bayar</th>
                        <th>Uang Diterima</th>
                        <th>Kembalian</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($data_transaksi) > 0): ?>
                        <?php foreach($data_transaksi as $index => $transaksi): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td>
                                <strong><?php echo $transaksi['kode_transaksi']; ?></strong>
                                <br>
                                <small style="color: #666;">ID: <?php echo $transaksi['id_transaksi']; ?></small>
                            </td>
                            <td style="font-weight: bold; color: var(--primary);">
                                Rp <?php echo number_format($transaksi['total_bayar']); ?>
                            </td>
                            <td>
                                Rp <?php echo number_format($transaksi['uang_dibayar']); ?>
                            </td>
                            <td style="font-weight: bold; color: var(--success);">
                                Rp <?php echo number_format($transaksi['kembalian']); ?>
                            </td>
                            <td>
                                <?php echo date('d/m/Y', strtotime($transaksi['tanggal'])); ?>
                                <br>
                                <small><?php echo date('H:i:s', strtotime($transaksi['tanggal'])); ?></small>
                            </td>
                            <td>
                                <span class="status-success">
                                    <i class="fas fa-check"></i> Sukses
                                </span>
                            </td>
                            <td class="no-print">
                                <div class="actions">
                                    <button onclick="lihatDetail('<?php echo $transaksi['id_transaksi']; ?>')" 
                                            class="btn-action btn-view">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button onclick="cetakStruk('<?php echo $transaksi['kode_transaksi']; ?>')" 
                                            class="btn-action btn-print">
                                        <i class="fas fa-print"></i>
                                    </button>
                                    <button onclick="hapusTransaksi('<?php echo $transaksi['id_transaksi']; ?>')" 
                                            class="btn-action btn-delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="no-data">
                                <i class="fas fa-inbox fa-3x" style="color: #e9ecef; margin-bottom: 20px;"></i>
                                <h3>Tidak ada data transaksi</h3>
                                <p>Belum ada transaksi yang tercatat di sistem</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- FOOTER INFO -->
        <div style="text-align: center; margin-top: 30px; color: #666; font-size: 0.9rem;">
            <p>
                <i class="fas fa-info-circle"></i>
                Laporan ini diambil dari tabel <strong>transaksi1</strong> di database <strong>db_furniture</strong>
                | Total data: <?php echo $jumlah_transaksi; ?> transaksi
            </p>
        </div>
    </div>
    
    <script>
    // Fungsi untuk melihat detail transaksi
    function lihatDetail(id) {
        window.location.href = `index.php?page=detail_transaksi&id=${id}`;
    }
    
   function cetakStruk(kode) {
    console.log('=== DEBUG CETAK STRUK ===');
    
    // Semua kemungkinan URL
    const baseURL = window.location.origin;
    const currentPath = window.location.pathname;
    console.log('Base URL:', baseURL);
    console.log('Current Path:', currentPath);
    
    // Potong untuk dapatkan folder
    const lastSlash = currentPath.lastIndexOf('/');
    const folderPath = currentPath.substring(0, lastSlash + 1);
    console.log('Folder Path:', folderPath);
    
    // URL 1: Relatif sederhana
    const url1 = 'print_struk.php?kode=' + encodeURIComponent(kode);
    console.log('URL 1 (relatif):', url1);
    
    // URL 2: Dari folder
    const url2 = folderPath + 'print_struk.php?kode=' + encodeURIComponent(kode);
    console.log('URL 2 (dari folder):', url2);
    
    // URL 3: Full URL
    const url3 = baseURL + folderPath + 'print_struk.php?kode=' + encodeURIComponent(kode);
    console.log('URL 3 (full):', url3);
    
    // Buka semua di console dulu, copy URL 3 dan test manual
    alert('Copy URL ini dan test di tab baru:\n' + url3);
    
    // Coba buka
    try {
        const printWindow = window.open(url3, '_blank');
        if (printWindow) {
            printWindow.focus();
        } else {
            alert('Popup diblokir! Allow popups untuk situs ini.');
        }
    } catch (e) {
        console.error('Error:', e);
        alert('Error: ' + e.message);
    }
}
    
    // Fungsi untuk menghapus transaksi
    function hapusTransaksi(id) {
        if(confirm('Apakah Anda yakin ingin menghapus transaksi ini?')) {
            window.location.href = `hapus_transaksi.php?id=${id}`;
        }
    }
    
    // Fungsi untuk mengatur tanggal default ke hari ini
    document.addEventListener('DOMContentLoaded', function() {
        const tanggalInput = document.getElementById('tanggal');
        if(!tanggalInput.value) {
            const today = new Date().toISOString().split('T')[0];
            tanggalInput.value = today;
        }
    });
    </script>
</body>
</html>