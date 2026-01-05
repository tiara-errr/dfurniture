        <h4>Data Produk</h4>
        <br />
        <?php if(isset($_GET['success-stok'])){?>
        <div class="alert alert-success">
            <p>Tambah Stok Berhasil !</p>
        </div>
        <?php }?>
        <?php if(isset($_GET['success'])){?>
        <div class="alert alert-success">
            <p>Tambah Data Berhasil !</p>
        </div>
        <?php }?>
        <?php if(isset($_GET['remove'])){?>
        <div class="alert alert-danger">
            <p>Hapus Data Berhasil !</p>
        </div>
        <?php }?>

        <?php 
			$sql=" select * from produk where stok <= 3";
			$row = $config -> prepare($sql);
			$row -> execute();
			$r = $row -> rowCount();
			if($r > 0){
				echo "
				<div class='alert alert-warning'>
					<span class='glyphicon glyphicon-info-sign'></span> Ada <span style='color:red'>$r</span> Produk yang Stok tersisa sudah kurang dari 3 items. silahkan pesan lagi !!
					<span class='pull-right'><a href='index.php?page=produk&stok=yes'>Cek Produk <i class='fa fa-angle-double-right'></i></a></span>
				</div>
				";	
			}
		?>
        <!-- Trigger the modal with a button -->
        <button type="button" class="btn btn-primary btn-md mr-2" data-toggle="modal" data-target="#myModal">
            <i class="fa fa-plus"></i> Insert Data</button>
        <a href="index.php?page=produk&stok=yes" class="btn btn-warning btn-md mr-2">
            <i class="fa fa-list"></i> Sortir Stok Kurang</a>
        <a href="index.php?page=produk" class="btn btn-success btn-md">
            <i class="fa fa-refresh"></i> Refresh Data</a>
        <div class="clearfix"></div>
        <br />
        <!-- view barang -->
        <div class="card card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-sm" id="example1">
                    <thead>
                        <tr style="background:#DFF0D8;color:#333;">
                            <th>No.</th>
                            <th>ID Produk</th>
                            <th>Kategori</th>
                            <th>Supplier</th>
                            <th>Nama Produk</th>
                            <th>Merk</th>
                            <th>Stok</th>
                            <th>Harga Beli</th>
                            <th>Harga Jual</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
						$totalBeli = 0;
						$totalJual = 0;
						$totalStok = 0;
						if($_GET['stok'] == 'yes')
						{
							$hasil = $lihat -> produk_stok();

						}else{
							$hasil = $lihat -> produk();
						}
						$no=1;
						foreach($hasil as $isi) {
					?>
                        <tr>
                            <td><?php echo $no;?></td>
                            <td><?php echo $isi['id_produk'];?></td>
                            <td><?php echo $isi['nama_kategori'];?></td>
                            <td><?php echo $isi['nama_supplier'];?></td>
                            <td><?php echo $isi['nama_produk'];?></td>
                            <td><?php echo $isi['merk'];?></td>
                            <td>
                                <?php if($isi['stok'] == '0'){?>
                                <button class="btn btn-danger"> Habis</button>
                                <?php }else{?>
                                <?php echo $isi['stok'];?>
                                <?php }?>
                            </td>
                            <td>Rp.<?php echo number_format($isi['harga_beli']);?>,-</td>
                            <td>Rp.<?php echo number_format($isi['harga_jual']);?>,-</td>
                            <td>
                                <?php if($isi['stok'] <=  '3'){?>
<form method="POST" action="fungsi/edit/edit.php?stok=edit">
    <input type="text" name="restok" class="form-control">
    <input type="hidden" name="id" value="<?php echo $isi['id_produk'];?>" class="form-control">
    <button class="btn btn-primary btn-sm" type="submit"> <!-- TAMBAHKAN type="submit" -->
        Restok
    </button>
</form>
                                    <a href="fungsi/hapus/hapus.php?produk=hapus&id=<?php echo $isi['id_produk'];?>"
                                        onclick="javascript:return confirm('Hapus Data Produk ?');">
                                        <button class="btn btn-danger btn-sm">Hapus</button></a>
                                </form>
                                <?php }else{?>
                                <a href="index.php?page=produk/details&produk=<?php echo $isi['id_produk'];?>"><button
                                        class="btn btn-primary btn-xs">Details</button></a>

                                <a href="index.php?page=produk/edit&produk=<?php echo $isi['id_produk'];?>"><button
                                        class="btn btn-warning btn-xs">Edit</button></a>
                                <a href="fungsi/hapus/hapus.php?produk=hapus&id=<?php echo $isi['id_produk'];?>"
                                    onclick="javascript:return confirm('Hapus Data Produk ?');"><button
                                        class="btn btn-danger btn-xs">Hapus</button></a>
                                <?php }?>
                        </tr>
                        <?php 
							$no++; 
							$totalBeli += $isi['harga_beli'] * $isi['stok']; 
							$totalJual += $isi['harga_jual'] * $isi['stok'];
							$totalStok += $isi['stok'];
						}
					?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="6">Total </td>
                            <th><?php echo $totalStok;?></td>
                            <th>Rp.<?php echo number_format($totalBeli);?>,-</td>
                            <th>Rp.<?php echo number_format($totalJual);?>,-</td>
                            <th colspan="2" style="background:#ddd"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <!-- end view barang -->
        <!-- tambah barang MODALS-->
        <!-- Modal -->

        <div id="myModal" class="modal fade" role="dialog">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content" style=" border-radius:0px;">
                    <div class="modal-header" style="background:#285c64;color:#fff;">
                        <h5 class="modal-title"><i class="fa fa-plus"></i> Tambah Produk</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="fungsi/tambah/tambah.php?produk=tambah" method="POST">
                        <div class="modal-body">
                            <table class="table table-striped bordered">
                                <?php
									$format = $lihat -> produk_id();
								?>
                                <tr>
                                    <td>ID Produk</td>
                                    <td><input type="text" readonly="readonly" required value="<?php echo $format;?>"
                                            class="form-control" name="id"></td>
                                </tr>
                                <tr>
    <td>Kategori</td>
    <td>
        <select name="kategori" class="form-control" required>
            <option value="">-- Pilih Kategori --</option>
            <?php 
                $kat = $lihat->kategori(); 
                foreach($kat as $isi){ 
            ?>
                <option value="<?php echo $isi['id_kategori']; ?>" <?= $selected; ?>>
                    <?php echo $isi['nama_kategori']; ?>
                </option>
            <?php } ?>
        </select>
    </td>
</tr>

					<tr>
    <td>Supplier</td>
    <td>
        <select name="supplier" class="form-control" required> <!-- GANTI name="id_supplier" jadi "supplier" -->
            <option value="">-- Pilih Supplier --</option>
            <?php  
                $sup = $lihat->supplier(); 
                foreach($sup as $s){ 
                    $selected = ($s['id_supplier'] == $hasil['id_supplier']) ? 'selected' : '';
            ?>
                <option value="<?php echo $s['id_supplier']; ?>" <?= $selected; ?>>
                    <?php echo $s['nama_supplier']; ?>
                </option>
            <?php }?>
        </select>
    </td>
</tr>
                                <tr>
                                    <td>Nama Produk</td>
                                    <td><input type="text" placeholder="Nama Produk" required class="form-control"
                                            name="nama"></td>
                                </tr>
                                <tr>
                                    <td>Merk Produk</td>
                                    <td><input type="text" placeholder="Merk Produk" required class="form-control"
                                            name="merk"></td>
                                </tr>
                                <tr>
                                    <td>Harga Beli</td>
                                    <td><input type="number" placeholder="Harga beli" required class="form-control"
                                            name="beli"></td>
                                </tr>
                                <tr>
                                    <td>Harga Jual</td>
                                    <td><input type="number" placeholder="Harga Jual" required class="form-control"
                                            name="jual"></td>
                                </tr>
                                <tr>
                                    <td>Stok</td>
                                    <td><input type="number" required Placeholder="Stok" class="form-control"
                                            name="stok"></td>
                                </tr>
                                <tr>
    <td>Tanggal Input</td>
    <td><input type="text" required readonly="readonly" class="form-control"
            value="<?php echo  date("j F Y, G:i");?>" name="tgl"></td>
</tr>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> Insert
                                Data</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>