<?php


session_start();
if (!empty($_SESSION['admin'])) {
    require '../../config.php';
    if (!empty(htmlentities($_GET['kategori']))) {
        $id= htmlentities($_GET['id']);
        $data[] = $id;
        $sql = 'DELETE FROM kategori WHERE id_kategori=?';
        $row = $config -> prepare($sql);
        $row -> execute($data);
        echo '<script>window.location="../../index.php?page=kategori&&remove=hapus-data"</script>';
    }

    if (!empty(htmlentities($_GET['supplier']))) {
    $id = htmlentities($_GET['id']);
    $data[] = $id;
    $sql = 'DELETE FROM supplier WHERE id_supplier=?';
    $row = $config -> prepare($sql);
    $row -> execute($data);
    echo '<script>window.location="../../index.php?page=supplier&&remove=hapus-data"</script>';
}

    if (!empty(htmlentities($_GET['produk']))) {
        $id= htmlentities($_GET['id']);
        $data[] = $id;
        $sql = 'DELETE FROM produk WHERE id_produk=?';
        $row = $config -> prepare($sql);
        $row -> execute($data);
        echo '<script>window.location="../../index.php?page=produk&&remove=hapus-data"</script>';
    }

    if (!empty(htmlentities($_GET['jual']))) {
        $dataI[] = htmlentities($_GET['prd']);
        $sqlI = 'select*from produk where id_produk=?';
        $rowI = $config -> prepare($sqlI);
        $rowI -> execute($dataI);
        $hasil = $rowI -> fetch();

        /*$jml = htmlentities($_GET['jml']) + $hasil['stok'];

        $dataU[] = $jml;
        $dataU[] = htmlentities($_GET['prd']);
        $sqlU = 'UPDATE produk SET stok =? where id_produk=?';
        $rowU = $config -> prepare($sqlU);
        $rowU -> execute($dataU);*/

        $id = htmlentities($_GET['id']);
        $data[] = $id;
        $sql = 'DELETE FROM transaksi WHERE id_transaksi=?';
        $row = $config -> prepare($sql);
        $row -> execute($data);
        echo '<script>window.location="../../index.php?page=jual"</script>';
    }

if(isset($_GET['transaksi']) && $_GET['transaksi'] == 'jual'){
    // HAPUS SEMUA TRANSAKSI DENGAN STATUS CART DARI DATABASE
    $sql = 'DELETE FROM transaksi WHERE status = "cart"';
    $row = $config->prepare($sql);
    $row->execute();
    
    // HAPUS JUGA DARI SESSION JIKA ADA
    if(isset($_SESSION['keranjang'])){
        unset($_SESSION['keranjang']);
    }
    
    echo '<script>
            alert("Keranjang berhasil direset!");
            window.location.href = "../../index.php?page=jual&success=hapus";
          </script>';
    exit();
}
    
    if (!empty(htmlentities($_GET['laporan']))) {
        $sql = 'DELETE FROM detail_transaksi';
        $row = $config -> prepare($sql);
        $row -> execute();
        echo '<script>window.location="../../index.php?page=laporan&remove=hapus"</script>';
    }
}
?>