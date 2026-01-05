<h4>Supplier</h4>
<br />
<?php if(isset($_GET['success'])){?>
<div class="alert alert-success">
    <p>Tambah Data Berhasil !</p>
</div>
<?php }?>
<?php if(isset($_GET['success-edit'])){?>
<div class="alert alert-success">
    <p>Update Data Berhasil !</p>
</div>
<?php }?>
<?php if(isset($_GET['remove'])){?>
<div class="alert alert-danger">
    <p>Hapus Data Berhasil !</p>
</div>
<?php }?>
<?php 
    if(!empty($_GET['uid'])){
    $sql = "SELECT * FROM supplier WHERE id_supplier = ?";
    $row = $config->prepare($sql);
    $row->execute(array($_GET['uid']));
    $edit = $row->fetch();
?>
<!-- FORM EDIT SUPPLIER YANG LENGKAP -->
<form method="POST" action="fungsi/edit/edit.php?supplier=edit">
    <table>
        <tr>
            <td style="width:15pc;">
                <input type="text" class="form-control" value="<?= $edit['nama_supplier'];?>" 
                       required name="supplier" placeholder="Nama Supplier">
                <input type="hidden" name="id" value="<?= $edit['id_supplier'];?>">
            </td>
            <td style="width:12pc;">
                <input type="text" class="form-control" value="<?= $edit['telepon'];?>" 
                       required name="telepon" placeholder="Telepon">
            </td>
            <td style="width:18pc;">
                <input type="text" class="form-control" value="<?= $edit['alamat'];?>" 
                       required name="alamat" placeholder="Alamat">
            </td>
            <td style="padding-left:10px;">
                <button type="submit" class="btn btn-primary"><i class="fa fa-edit"></i> Ubah Data</button>
            </td>
        </tr>
    </table>
</form>
<?php }else{?>
<!-- FORM TAMBAH SUPPLIER -->
<form method="POST" action="fungsi/tambah/tambah.php?supplier=tambah">
    <table>
        <tr>
            <td style="width:15pc;">
                <input type="text" class="form-control" required name="nama_supplier" placeholder="Nama Supplier">
            </td>
            <td style="width:12pc;">
                <input type="text" class="form-control" required name="telepon" placeholder="Telepon">
            </td>
            <td style="width:18pc;">
                <input type="text" class="form-control" required name="alamat" placeholder="Alamat">
            </td>
            <td style="padding-left:10px;">
                <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> Insert Data</button>
            </td>
        </tr>
    </table>
</form>
<?php }?>

<br />
<div class="card card-body">
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-sm" id="example1">
            <thead>
				<tr style="background:#DFF0D8;color:#333;">
    <th>No.</th>
    <th>Supplier</th>
    <th>Telepon</th>    <!-- PERBAIKAN 1 -->
    <th>Alamat</th>     <!-- PERBAIKAN 2 -->
    <th>Aksi</th>
</tr>
               
            </thead>
            <tbody>
    <?php 
	$hasil = $lihat -> supplier();
	$no=1;
	foreach($hasil as $isi){
?>
	<tr>
        <td><?php echo $no;?></td>
        <td><?php echo $isi['nama_supplier'];?></td>
        <td><?php echo $isi['telepon'];?></td>
        <td><?php echo $isi['alamat'];?></td>
        <td>
            <a href="index.php?page=supplier&uid=<?php echo $isi['id_supplier'];?>">
                <button class="btn btn-warning">Edit</button>
            </a>
            <a href="fungsi/hapus/hapus.php?supplier=hapus&id=<?php echo $isi['id_supplier'];?>"
                onclick="javascript:return confirm('Hapus Data Supplier ?');">
                <button class="btn btn-danger">Hapus</button>
            </a>
        </td>
    </tr>
    <?php $no++; }?>
</tbody>
        </table>
    </div>
</div>