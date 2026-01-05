<?php
session_start();
if (!empty($_SESSION['admin'])) {
    require '../../config.php';
    if (!empty($_GET['pengaturan'])) {
        $nama= htmlentities($_POST['namatoko']);
        $alamat = htmlentities($_POST['alamat']);
        $kontak = htmlentities($_POST['kontak']);
        $pemilik = htmlentities($_POST['pemilik']);
        $id = '1';

        $data[] = $nama;
        $data[] = $alamat;
        $data[] = $kontak;
        $data[] = $pemilik;
        $data[] = $id;
        $sql = 'UPDATE toko SET nama_toko=?, alamat_toko=?, tlp=?, nama_pemilik=? WHERE id_toko = ?';
        $row = $config -> prepare($sql);
        $row -> execute($data);
        echo '<script>window.location="../../index.php?page=pengaturan&success=edit-data"</script>';
    }

   if (!empty($_GET['kategori'])) {

    $nama = htmlentities($_POST['kategori']);
    $id   = htmlentities($_POST['id']);

    $data = [];          // ← WAJIB
    $data[] = $nama;
    $data[] = $id;

    $sql = 'UPDATE kategori 
            SET nama_kategori = ? 
            WHERE id_kategori = ?';

    $row = $config->prepare($sql);
    $row->execute($data);

    echo '<script>
            window.location="../../index.php?page=kategori&uid='.$id.'&success-edit=edit-data"
          </script>';
}

if (!empty($_GET['supplier'])) {
    $nama_supplier = htmlentities($_POST['supplier']); // name di form
    $telepon = htmlentities($_POST['telepon']);
    $alamat = htmlentities($_POST['alamat']);
    $id = htmlentities($_POST['id']);

    $data = [];
    $data[] = $nama_supplier;
    $data[] = $telepon;
    $data[] = $alamat;
    $data[] = $id;

    $sql = 'UPDATE supplier 
            SET nama_supplier = ?, telepon = ?, alamat = ? 
            WHERE id_supplier = ?';
    
    $row = $config->prepare($sql);
    $row->execute($data);

    echo '<script>window.location="../../index.php?page=supplier&success-edit=edit-data"</script>';
}

    if (!empty($_GET['stok'])) {
        echo "Masuk ke bagian stok<br>";
        
        $restok = htmlentities($_POST['restok']);
        $id = htmlentities($_POST['id']);
        
        echo "restok: $restok<br>";
        echo "id: $id<br>";
        
        // KODE ASLI LANJUTAN
        $dataS[] = $id;
        $sqlS = 'select*from produk WHERE id_produk=?';
        $rowS = $config -> prepare($sqlS);
        $rowS -> execute($dataS);
        $hasil = $rowS -> fetch();

        $stok = $restok + $hasil['stok'];

        $data[] = $stok;
        $data[] = $id;
        $sql = 'UPDATE produk SET stok=? WHERE id_produk=?';
        $row = $config -> prepare($sql);
        $row -> execute($data);
        echo '<script>window.location="../../index.php?page=produk&success-stok=stok-data"</script>';
    }

    if (!empty($_GET['produk'])) {

    $id        = htmlentities($_POST['id']);
    $kategori  = htmlentities($_POST['kategori']);
    $supplier  = htmlentities($_POST['supplier']);
    $nama      = htmlentities($_POST['nama']);
    $merk      = htmlentities($_POST['merk']);
    $beli      = htmlentities($_POST['beli']);
    $jual      = htmlentities($_POST['jual']);
    $stok      = htmlentities($_POST['stok']);
    $tgl_update = date('Y-m-d H:i:s'); // PAKAI $tgl_update

    $data = [
        $kategori,
        $supplier,
        $nama,
        $merk,
        $beli,
        $jual,
        $stok,
        $tgl_update, // ← GANTI INI! PAKAI $tgl_update
        $id
    ];

    $sql = "UPDATE produk SET 
                id_kategori = ?, 
                id_supplier = ?, 
                nama_produk = ?, 
                merk = ?, 
                harga_beli = ?, 
                harga_jual = ?, 
                stok = ?, 
                tgl_update = ?
            WHERE id_produk = ?";

    $row = $config->prepare($sql);
    $row->execute($data);

    echo '<script>window.location="../../index.php?page=produk&success=edit-data"</script>';
}

    if (!empty($_GET['gambar'])) {
        $id = htmlentities($_POST['id']);
        set_time_limit(0);
        $allowedImageType = array("image/gif", "image/JPG", "image/jpeg", "image/pjpeg", "image/png", "image/x-png", 'image/webp');
        $filepath = $_FILES['foto']['tmp_name'];
        $fileSize = filesize($filepath);
        $fileinfo = finfo_open(FILEINFO_MIME_TYPE);
        $filetype = finfo_file($fileinfo, $filepath);
        $allowedTypes = [
            'image/png'   => 'png',
            'image/jpeg'  => 'jpg',
            'image/gif'   => 'gif',
            'image/jpg'   => 'jpeg',
            'image/webp'  => 'webp'
        ];
        if(!in_array($filetype, array_keys($allowedTypes))) {
            echo '<script>alert("You can only upload JPG, PNG and GIF file");window.location="../../index.php?page=user"</script>';
            exit;
        }else if ($_FILES['foto']["error"] > 0) {
            echo '<script>alert("You can only upload JPG, PNG and GIF file");window.location="../../index.php?page=user"</script>';
            exit;
        } elseif (!in_array($_FILES['foto']["type"], $allowedImageType)) {
            // echo "You can only upload JPG, PNG and GIF file";
            // echo "<font face='Verdana' size='2' ><BR><BR><BR>
            // 		<a href='../../index.php?page=user'>Back to upform</a><BR>";
            echo '<script>alert("You can only upload JPG, PNG and GIF file");window.location="../../index.php?page=user"</script>';
            exit;
        } elseif (round($_FILES['foto']["size"] / 1024) > 4096) {
            // echo "WARNING !!! Besar Gambar Tidak Boleh Lebih Dari 4 MB";
            // echo "<font face='Verdana' size='2' ><BR><BR><BR>
            // 		<a href='../../index.php?page=user'>Back to upform</a><BR>";
            echo '<script>alert("WARNING !!! Besar Gambar Tidak Boleh Lebih Dari 4 MB");window.location="../../index.php?page=user"</script>';
            exit;
        } else {
            $dir = '../../assets/img/user/';
            $tmp_name = $_FILES['foto']['tmp_name'];
            $name = time().basename($_FILES['foto']['name']);
            if (move_uploaded_file($tmp_name, $dir.$name)) {
                //post foto lama
                $foto2 = $_POST['foto2'];
                //remove foto di direktori
                unlink('../../assets/img/user/'.$foto2.'');
                //input foto
                $id = $_POST['id'];
                $data[] = $name;
                $data[] = $id;
                $sql = 'UPDATE member SET gambar=?  WHERE member.id_member=?';
                $row = $config -> prepare($sql);
                $row -> execute($data);
                echo '<script>window.location="../../index.php?page=user&success=edit-data"</script>';
            } else {
                echo '<script>alert("Masukan Gambar !");window.location="../../index.php?page=user"</script>';
                exit;
            }
        }
    }

    if (!empty($_GET['profil'])) {
        $id = htmlentities($_POST['id']);
        $nama = htmlentities($_POST['nama']);
        $alamat = htmlentities($_POST['alamat']);
        $tlp = htmlentities($_POST['tlp']);
        $email = htmlentities($_POST['email']);
        $nik = htmlentities($_POST['nik']);

        $data[] = $nama;
        $data[] = $alamat;
        $data[] = $tlp;
        $data[] = $email;
        $data[] = $nik;
        $data[] = $id;
        $sql = 'UPDATE member SET nm_member=?,alamat_member=?,telepon=?,email=?,NIK=? WHERE id_member=?';
        $row = $config -> prepare($sql);
        $row -> execute($data);
        echo '<script>window.location="../../index.php?page=user&success=edit-data"</script>';
    }
    
    if (!empty($_GET['pass'])) {
        $id = htmlentities($_POST['id']);
        $user = htmlentities($_POST['user']);
        $pass = htmlentities($_POST['pass']);

        $data[] = $user;
        $data[] = $pass;
        $data[] = $id;
        $sql = 'UPDATE login SET user=?,pass=md5(?) WHERE id_member=?';
        $row = $config -> prepare($sql);
        $row -> execute($data);
        echo '<script>window.location="../../index.php?page=user&success=edit-data"</script>';
    }

    if (!empty($_GET['jual'])) {
        $id = htmlentities($_POST['id']);
        $id_produk = htmlentities($_POST['id_produk']);
        $jumlah = htmlentities($_POST['jumlah']);

        $sql_tampil = "select *from produk where produk.id_produk=?";
        $row_tampil = $config -> prepare($sql_tampil);
        $row_tampil -> execute(array($id_produk));
        $hasil = $row_tampil -> fetch();

        if ($hasil['stok'] > $jumlah) {
            $jual = $hasil['harga_jual'];
            $total = $jual * $jumlah;
            $data1[] = $jumlah;
            $data1[] = $total;
            $data1[] = $id;
            $sql1 = 'UPDATE transaksi SET jumlah=?,total=? WHERE id_transaksi=?';
            $row1 = $config -> prepare($sql1);
            $row1 -> execute($data1);
            echo '<script>window.location="../../index.php?page=jual#keranjang"</script>';
        } else {
            echo '<script>alert("Keranjang Melebihi Stok Produk Anda !");
					window.location="../../index.php?page=jual#keranjang"</script>';
        }
    }

    if (!empty($_GET['cari_produk'])) {
        $cari = trim(strip_tags($_POST['keyword']));
        if ($cari == '') {
        } else {
            $sql = "select produk.*, kategori.id_kategori, kategori.nama_kategori
					from produk inner join kategori on produk.id_kategori = kategori.id_kategori
					where produk.id_produk like '%$cari%' or produk.nama_produk like '%$cari%' or produk.merk like '%$cari%'";
            $row = $config -> prepare($sql);
            $row -> execute();
            $hasil1= $row -> fetchAll();
            ?>
		<table class="table table-stripped" width="100%" id="example2">
			<tr>
				<th>ID Produk</th>
				<th>Nama Produk</th>
				<th>Merk</th>
				<th>Harga Jual</th>
				<th>Aksi</th>
			</tr>
		<?php foreach ($hasil1 as $hasil) {?>
			<tr>
				<td><?php echo $hasil['id_produk'];?></td>
				<td><?php echo $hasil['nama_produk'];?></td>
				<td><?php echo $hasil['merk'];?></td>
				<td><?php echo $hasil['harga_jual'];?></td>
				<td>
				<a href="fungsi/tambah/tambah.php?jual=jual&id=<?php echo $hasil['id_produk'];?>" 
   class="btn btn-success">
   <i class="fa fa-shopping-cart"></i>
</a>

			</tr>
		<?php }?>
		</table>
<?php
        }
    }
}
