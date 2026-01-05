<?php

session_start();
if (!empty($_SESSION['admin'])) {
    require '../../config.php';

    /* ================= KATEGORI ================= */
  if (!empty($_GET['kategori'])) {
    $nama = htmlentities($_POST['kategori']);
    $tgl = date("Y-m-d H:i:s");
    
    // GENERATE ID: KT + angka
    $sql_max = "SELECT MAX(id_kategori) as max_id FROM kategori WHERE id_kategori LIKE 'KT%'";
    $row_max = $config->prepare($sql_max);
    $row_max->execute();
    $max = $row_max->fetch();
    
    if(empty($max['max_id'])) {
        $new_id = 'KT1';
    } else {
        $last_num = (int) str_replace('KT', '', $max['max_id']);
        $new_id = 'KT' . ($last_num + 1);
    }
    
    $data = [];
    $data[] = $new_id;
    $data[] = $nama;
    $data[] = $tgl;
    
    $sql = 'INSERT INTO kategori (id_kategori, nama_kategori, tgl_input) VALUES (?,?,?)';
    $row = $config->prepare($sql);
    
    if($row->execute($data)) {
        echo '<script>
                alert("Kategori berhasil ditambahkan!");
                window.location.href = "../../index.php?page=kategori&success=tambah-data";
              </script>';
        exit();
    } else {
        $error = $row->errorInfo();
        echo '<script>
                alert("Gagal: ' . addslashes($error[2]) . '");
                window.history.back();
              </script>';
        exit();
    }
}
/* ================= TAMBAH SUPPLIER ================= */
/* ================= TAMBAH SUPPLIER ================= */
if (!empty($_GET['supplier'])) {
    $nama_supplier = htmlentities($_POST['nama_supplier']);
    $telepon = htmlentities($_POST['telepon']);
    $alamat = htmlentities($_POST['alamat']);
    
    // COBA TANPA TANGGAL DULU
    $data = [];
    $data[] = $nama_supplier;
    $data[] = $telepon;
    $data[] = $alamat;

    // COBA INI DULU
    $sql = 'INSERT INTO supplier (nama_supplier, telepon, alamat) VALUES (?,?,?)';
    
    $row = $config->prepare($sql);
    
    if($row->execute($data)) {
        echo '<script>
                alert("Supplier berhasil ditambahkan!");
                window.location.href = "../../index.php?page=supplier&success=tambah-data";
              </script>';
        exit();
    } else {
        $error = $row->errorInfo();
        echo '<script>
                alert("Gagal: ' . addslashes($error[2]) . '");
                window.history.back();
              </script>';
        exit();
    }
}

    /* ================= PRODUK ================= */
    if (!empty($_GET['produk'])) {

        $id          = htmlentities($_POST['id']);
        $kategori    = htmlentities($_POST['kategori']);
        $supplier = htmlentities($_POST['supplier']);
        $nama        = htmlentities($_POST['nama']);
        $merk        = htmlentities($_POST['merk']);
        $beli        = htmlentities($_POST['beli']);
        $jual        = htmlentities($_POST['jual']);
        $stok        = htmlentities($_POST['stok']);
        $tgl = date('Y-m-d H:i:s');

        $data = [];
        $data[] = $id;
        $data[] = $kategori;
        $data[] = $supplier;
        $data[] = $nama;
        $data[] = $merk;
        $data[] = $beli;
        $data[] = $jual;
        $data[] = $stok;
        $data[] = $tgl;

        $sql = 'INSERT INTO produk 
                (id_produk,id_kategori,id_supplier,nama_produk,merk,harga_beli,harga_jual,stok,tgl_input) 
                VALUES (?,?,?,?,?,?,?,?,?)';

        $row = $config->prepare($sql);
        $row->execute($data);

        echo '<script>window.location="../../index.php?page=produk&success=tambah-data"</script>';
    }

    /* ================= JUAL ================= */
    if (!empty($_GET['jual'])) {
        $id = $_GET['id'];

        // ambil data produk
        $sql = 'SELECT * FROM produk WHERE id_produk = ?';
        $row = $config->prepare($sql);
        $row->execute(array($id));
        $hsl = $row->fetch();

        if ($hsl['stok'] > 0) {

            $jumlah = 1;
            $total  = $hsl['harga_jual'];
            $tgl    = date("Y-m-d H:i:s");
            $status = "cart";

            $data = [];
            $data[] = $id;
            $data[] = $jumlah;
            $data[] = $total;
            $data[] = $tgl;
            $data[] = $status;

            $sql1 = 'INSERT INTO transaksi (id_produk,jumlah,total,tanggal_input,status)
                     VALUES (?,?,?,?,?)';
            $row1 = $config->prepare($sql1);
            $row1->execute($data);

            echo '<script>window.location="../../index.php?page=jual&success=tambah-data"</script>';
        } else {
            echo '<script>
                alert("Stok Produk Anda Telah Habis !");
                window.location="../../index.php?page=jual#keranjang"
            </script>';
        }
    }
}
