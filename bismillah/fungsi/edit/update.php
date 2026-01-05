<?php
session_start();

if (!empty($_SESSION['admin'])) {
    if(isset($_POST['update'])){
        $id_produk = $_POST['id_produk'];
        $jumlah = $_POST['jumlah'];

        if(isset($_SESSION['keranjang'][$id_produk])){
            $_SESSION['keranjang'][$id_produk] = $jumlah;
        }
    }
}

header("Location: ../../index.php?page=jual");
exit;
?>
