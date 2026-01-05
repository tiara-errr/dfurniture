<h3>Dashboard</h3>
<br/>

<?php 
$sql = "SELECT * FROM produk WHERE stok <= 3";
$row = $config->prepare($sql);
$row->execute();
$r = $row->rowCount();
if($r > 0){
    echo "
    <div class='alert alert-warning'>
        <i class='fas fa-exclamation-triangle'></i> Ada <span style='color:red'>$r</span> produk yang stoknya kurang dari 3. Silahkan pesan lagi!
        <span class='float-right'><a href='index.php?page=produk&stok=yes'>Lihat Tabel <i class='fa fa-angle-double-right'></i></a></span>
    </div>
    ";  
}
?>

<?php 
$hasil_produk = $lihat->produk_row();
$hasil_kategori = $lihat->kategori_row();
$stok = $lihat->produk_stok_row();
$jual = $lihat->jual_row();
?>

<div class="row">
    <!-- CARD PRODUK -->
    <div class="col-md-3 mb-3">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body text-center">
                <i class="fas fa-cubes fa-3x text-primary mb-2"></i>
                <h4 class="font-weight-bold"><?php echo number_format($hasil_produk);?></h4>
                <p class="text-muted mb-0">Total Produk</p>
            </div>
            <div class="card-footer text-center">
                <a href='index.php?page=produk'>Lihat Detail <i class='fa fa-angle-double-right'></i></a>
            </div>
        </div>
    </div>

    <!-- CARD STOK -->
    <div class="col-md-3 mb-3">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body text-center">
                <i class="fas fa-boxes fa-3x text-success mb-2"></i>
                <h4 class="font-weight-bold"><?php echo number_format($stok['jml']);?></h4>
                <p class="text-muted mb-0">Total Stok</p>
            </div>
            <div class="card-footer text-center">
                <a href='index.php?page=produk'>Lihat Detail <i class='fa fa-angle-double-right'></i></a>
            </div>
        </div>
    </div>

    <!-- CARD TERJUAL -->
    <div class="col-md-3 mb-3">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body text-center">
                <i class="fas fa-shopping-cart fa-3x text-info mb-2"></i>
                <h4 class="font-weight-bold"><?php echo number_format($jual['stok']);?></h4>
                <p class="text-muted mb-0">Produk Terjual</p>
            </div>
            <div class="card-footer text-center">
                <a href='index.php?page=laporan'>Lihat Laporan <i class='fa fa-angle-double-right'></i></a>
            </div>
        </div>
    </div>

    <!-- CARD KATEGORI -->
    <div class="col-md-3 mb-3">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body text-center">
                <i class="fas fa-tags fa-3x text-warning mb-2"></i>
                <h4 class="font-weight-bold"><?php echo number_format($hasil_kategori);?></h4>
                <p class="text-muted mb-0">Kategori Produk</p>
            </div>
            <div class="card-footer text-center">
                <a href='index.php?page=kategori'>Lihat Kategori <i class='fa fa-angle-double-right'></i></a>
            </div>
        </div>
    </div>
</div>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Data dari PHP
let kategoriData = <?php 
    $data = $lihat->kategori_chart(); // nama_kategori + jumlah_terjual
    echo json_encode($data);
?>;

let produkData = <?php 
    $data_stok = $lihat->stok_chart(); // nama_produk + stok
    echo json_encode($data_stok);
?>;

// Chart Terjual Bar
new Chart(document.getElementById('chartTerjual'), {
    type: 'bar',
    data: {
        labels: kategoriData.map(item => item.nama_kategori),
        datasets: [{
            label: 'Terjual',
            data: kategoriData.map(item => item.jumlah_terjual),
            backgroundColor: 'rgba(54, 162, 235, 0.7)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: { tooltip: { mode: 'index', intersect: false } },
        scales: { y: { beginAtZero: true } }
    }
});

// Chart Stok Line
new Chart(document.getElementById('chartStok'), {
    type: 'line',
    data: {
        labels: produkData.map(item => item.nama_produk),
        datasets: [{
            label: 'Stok',
            data: produkData.map(item => item.stok),
            fill: true,
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            borderColor: 'rgba(75, 192, 192, 1)',
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        plugins: { tooltip: { mode: 'nearest' } },
        scales: { y: { beginAtZero: true } }
    }
});

// Pie Chart Kategori
new Chart(document.getElementById('chartKategori'), {
    type: 'pie',
    data: {
        labels: kategoriData.map(item => item.nama_kategori),
        datasets: [{
            label: 'Produk per Kategori',
            data: kategoriData.map(item => item.jumlah_produk),
            backgroundColor: [
                'rgba(255, 99, 132, 0.7)',
                'rgba(54, 162, 235, 0.7)',
                'rgba(255, 206, 86, 0.7)',
                'rgba(75, 192, 192, 0.7)',
                'rgba(153, 102, 255, 0.7)',
                'rgba(255, 159, 64, 0.7)'
            ],
            borderColor: '#fff',
            borderWidth: 1
        }]
    },
    options: { responsive: true, plugins: { tooltip: { enabled: true } } }
});
</script>
