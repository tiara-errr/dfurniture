<?php
// print_struk.php - VERSI RAPIH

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

// Ambil kode transaksi dari parameter URL
$kode_transaksi = isset($_GET['kode']) ? $_GET['kode'] : '';

// Fungsi untuk mengambil data transaksi
function getTransaksiByKode($db, $kode) {
    $sql = "SELECT * FROM transaksi1 WHERE kode_transaksi = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$kode]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fungsi untuk mengambil detail transaksi
function getDetailTransaksi($db, $id_transaksi) {
    $sql = "SELECT * FROM detail_transaksi WHERE id_transaksi = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$id_transaksi]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fungsi untuk mendapatkan nilai dengan berbagai kemungkinan nama kolom
function getValue($item, $possible_keys, $default = '') {
    foreach ($possible_keys as $key) {
        if (isset($item[$key]) && $item[$key] !== '') {
            return $item[$key];
        }
    }
    return $default;
}

// Ambil data transaksi
$transaksi = getTransaksiByKode($db, $kode_transaksi);

if (!$transaksi) {
    die("Transaksi tidak ditemukan!");
}

// Ambil detail transaksi
$detail_transaksi = getDetailTransaksi($db, $transaksi['id_transaksi']);

// Info toko
$nama_toko = "D'FURNITURE";
$alamat_toko = "Fox Town Factory Store";
$telepon_toko = "(081) 234567890";
$website = "www.d'furniturestore.com";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Transaksi <?php echo $kode_transaksi; ?></title>
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            .struk-container, .struk-container * {
                visibility: visible;
            }
            .struk-container {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
        }
        
        body {
            font-family: 'Courier New', monospace;
            margin: 0;
            padding: 10px;
            font-size: 12px;
            background: white;
        }
        
        .struk-container {
            width: 80mm; /* Lebar struk printer 80mm */
            margin: 0 auto;
            padding: 10px;
        }
        
        .header-struk {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        
        .nama-toko {
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        
        .info-toko {
            font-size: 10px;
            line-height: 1.3;
        }
        
        .info-transaksi {
            margin-bottom: 15px;
            font-size: 11px;
        }
        
        .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }
        
        .table-items {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            font-size: 11px;
        }
        
        .table-items th {
            border-bottom: 2px solid #000;
            padding: 4px 0;
            text-align: left;
            font-weight: bold;
        }
        
        .table-items td {
            padding: 3px 0;
            border-bottom: 1px dotted #ddd;
        }
        
        .table-items tr:last-child td {
            border-bottom: none;
        }
        
        .table-items .nama-produk {
            width: 60%;
        }
        
        .table-items .qty {
            width: 20%;
            text-align: center;
        }
        
        .table-items .harga {
            width: 20%;
            text-align: right;
        }
        
        /* HAPUS KOLOM SUBTOTAL */
        .table-items .subtotal {
            display: none;
        }
        
        .total-section {
            border-top: 2px solid #000;
            margin-top: 10px;
            padding-top: 10px;
            font-size: 12px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 4px 0;
        }
        
        .total-label {
            font-weight: bold;
        }
        
        .total-value {
            font-weight: bold;
        }
        
        .grand-total {
            font-size: 14px;
            color: #000;
            margin-top: 5px;
            padding-top: 5px;
            border-top: 2px dashed #000;
        }
        
        .footer-struk {
            text-align: center;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px dashed #000;
            font-size: 9px;
            line-height: 1.3;
        }
        
        .barcode {
            text-align: center;
            margin: 10px 0;
            font-family: monospace;
        }
        
        .thank-you {
            text-align: center;
            font-weight: bold;
            margin: 10px 0;
            text-transform: uppercase;
            font-size: 11px;
        }
        
        .item-total {
            text-align: right;
            font-size: 10px;
            margin-top: 5px;
            font-style: italic;
        }
        
        /* Hilangkan judul halaman print */
        @media print {
            @page {
                margin: 0;
            }
            body {
                margin: 1.6cm;
            }
        }
    </style>
</head>
<body>
    <div class="struk-container">
        <!-- HEADER TOKO -->
        <div class="header-struk">
            <div class="nama-toko"><?php echo $nama_toko; ?></div>
            <div class="info-toko">
                <?php echo $alamat_toko; ?><br>
                Telp: <?php echo $telepon_toko; ?><br>
                <?php echo $website; ?>
            </div>
        </div>
        
        <!-- INFO TRANSAKSI -->
        <div class="info-transaksi">
            <div class="row">
                <span>No. Transaksi:</span>
                <span><strong><?php echo $kode_transaksi; ?></strong></span>
            </div>
            <div class="row">
                <span>Tanggal:</span>
                <span><?php echo date('d/m/Y', strtotime($transaksi['tanggal'])); ?></span>
            </div>
            <div class="row">
                <span>Jam:</span>
                <span><?php echo date('H:i:s', strtotime($transaksi['tanggal'])); ?></span>
            </div>
            <div class="row">
                <span>Kasir:</span>
                <span>ADMIN</span>
            </div>
        </div>
        
        <!-- DAFTAR ITEM -->
        <table class="table-items">
            <thead>
                <tr>
                    <th class="nama-produk">PRODUK</th>
                    <th class="qty">QTY</th>
                    <th class="harga">HARGA</th>
                    <!-- HAPUS KOLOM SUBTOTAL DARI HEADER -->
                </tr>
            </thead>
            <tbody>
                <?php 
                $total_items = 0;
                $total_qty = 0;
                
                if(count($detail_transaksi) > 0): 
                    foreach($detail_transaksi as $item): 
                        $total_items++;
                        
                        // Ambil nilai dengan berbagai kemungkinan nama kolom
                        $nama_produk = getValue($item, ['nama_produk', 'nama_barang', 'nama', 'produk', 'barang'], 'Produk ' . $total_items);
                        $qty = getValue($item, ['qty', 'quantity', 'jumlah', 'jml'], 0);
                        $harga = getValue($item, ['harga', 'price', 'harga_satuan'], 0);
                        $subtotal = getValue($item, ['sub_total', 'subtotal', 'total'], 0);
                        
                        $total_qty += $qty;
                ?>
                <tr>
                    <td class="nama-produk"><?php echo htmlspecialchars($nama_produk); ?></td>
                    <td class="qty"><?php echo $qty; ?></td>
                    <td class="harga">Rp <?php echo number_format($harga, 0, ',', '.'); ?></td>
                    <!-- HAPUS KOLOM SUBTOTAL DARI BODY -->
                </tr>
                <?php endforeach; ?>
                <?php else: ?>
                <tr>
                    <td colspan="3" style="text-align: center; font-style: italic; padding: 10px;">
                        Detail item tidak tersedia
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <!-- INFO TOTAL ITEM -->
        <div class="item-total">
            Total: <?php echo $total_items; ?> item, <?php echo $total_qty; ?> pcs
        </div>
        
        <!-- TOTAL PEMBAYARAN -->
        <div class="total-section">
            <div class="total-row">
                <span class="total-label">Subtotal:</span>
                <span class="total-value">Rp <?php echo number_format($transaksi['total_bayar'], 0, ',', '.'); ?></span>
            </div>
            <div class="total-row">
                <span class="total-label">Tunai:</span>
                <span class="total-value">Rp <?php echo number_format($transaksi['uang_dibayar'], 0, ',', '.'); ?></span>
            </div>
            <div class="total-row">
                <span class="total-label">Kembali:</span>
                <span class="total-value">Rp <?php echo number_format($transaksi['kembalian'], 0, ',', '.'); ?></span>
            </div>
            <div class="total-row grand-total">
                <span>TOTAL:</span>
                <span>Rp <?php echo number_format($transaksi['total_bayar'], 0, ',', '.'); ?></span>
            </div>
        </div>
        
        <!-- BARCODE -->
        <div class="barcode">
            <div style="margin-bottom: 5px; letter-spacing: 2px;">*<?php echo $kode_transaksi; ?>*</div>
            <div style="font-size: 8px;">(Simpan untuk garansi)</div>
        </div>
        
        <!-- PESAN TERIMA KASIH -->
        <div class="thank-you">
            Terima kasih atas kunjungan anda
        </div>
        
        <!-- FOOTER -->
        <div class="footer-struk">
            Barang yang sudah dibeli<br>
            tidak dapat ditukar/dikembalikan<br>
            ** Struk ini sebagai bukti pembelian **<br>
            <br>
            Dicetak: <?php echo date('d/m/Y H:i:s'); ?>
        </div>
    </div>
    
    <script>
    // Auto print saat halaman terbuka
    window.onload = function() {
        setTimeout(function() {
            window.print();
        }, 500);
    }
    
    // Event listener untuk setelah cetak
    window.onafterprint = function() {
        setTimeout(function() {
            window.close();
        }, 1000);
    }
    </script>
</body>
</html>