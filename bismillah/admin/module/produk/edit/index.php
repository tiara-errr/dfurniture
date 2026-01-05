 <!--sidebar end-->

 <!-- **********************************************************************************************************************************************************
      MAIN CONTENT
      *********************************************************************************************************************************************************** -->
 <!--main content start-->
 <?php 
	$id = $_GET['produk'];
	$hasil = $lihat -> produk_edit($id);
?>
 <a href="index.php?page=produk" class="btn btn-primary mb-3"><i class="fa fa-angle-left"></i> Balik </a>
 <h4>Edit Produk</h4>
 <?php if(isset($_GET['success'])){?>
 <div class="alert alert-success">
     <p>Edit Data Berhasil !</p>
 </div>
 <?php }?>
 <?php if(isset($_GET['remove'])){?>
 <div class="alert alert-danger">
     <p>Hapus Data Berhasil !</p>
 </div>
 <?php }?>
<div class="card card-body">
	<div class="table-responsive">
		<table class="table table-striped">
			<form action="fungsi/edit/edit.php?produk=edit" method="POST">
				<tr>
					<td>ID Produk</td>
					<td><input type="text" readonly="readonly" class="form-control" value="<?php echo $hasil['id_produk'];?>"
							name="id"></td>
				</tr>
				<tr>
					<td>Kategori</td>
					<td>
						<select name="kategori" class="form-control">
							<option value="<?php echo $hasil['id_kategori'];?>"><?php echo $hasil['nama_kategori'];?></option>
							<option value="#">Pilih Kategori</option>
							<?php  $kat = $lihat -> kategori(); foreach($kat as $isi){ 	?>
							<option value="<?php echo $isi['id_kategori'];?>"><?php echo $isi['nama_kategori'];?></option>
							<?php }?>
						</select>
					</td>
				</tr>
				<tr>
    <td>Supplier</td>
    <td>
        <select name="supplier" class="form-control" required>
            <option value="">-- Pilih Supplier --</option>
            <?php  
                $sup = $lihat -> supplier(); 
                foreach($sup as $s){ 
                    $selected = ($s['id_supplier'] == $hasil['id_supplier']) ? 'selected' : '';
            ?>
            <option value="<?php echo $s['id_supplier'];?>" <?php echo $selected; ?>>
                <?php echo $s['nama_supplier'];?>
            </option>
            <?php } ?>
        </select>
    </td>
</tr>
				
				<tr>
					<td>Nama Produk</td>
					<td><input type="text" class="form-control" value="<?php echo $hasil['nama_produk'];?>" name="nama"></td>
				</tr>
				<tr>
					<td>Merk Produk</td>
					<td><input type="text" class="form-control" value="<?php echo $hasil['merk'];?>" name="merk"></td>
				</tr>
				<tr>
					<td>Harga Beli</td>
					<td><input type="number" class="form-control" value="<?php echo $hasil['harga_beli'];?>" name="beli"></td>
				</tr>
				<tr>
					<td>Harga Jual</td>
					<td><input type="number" class="form-control" value="<?php echo $hasil['harga_jual'];?>" name="jual"></td>
				</tr>
				<tr>
				</tr>
				<tr>
					<td>Stok</td>
					<td><input type="number" class="form-control" value="<?php echo $hasil['stok'];?>" name="stok"></td>
				</tr>
				<tr>
    <td>Tanggal Update</td>
    <td>
        <input type="text" readonly="readonly" class="form-control" 
               value="<?php echo date('Y-m-d H:i:s'); ?>" name="tgl">
    </td>
</tr>
				<tr>
					<td></td>
					<td><button class="btn btn-primary"><i class="fa fa-edit"></i> Update Data</button></td>
				</tr>
			</form>
		</table>
	</div>
</div>