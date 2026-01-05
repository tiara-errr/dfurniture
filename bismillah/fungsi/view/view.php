<?php
/*
* PROSES TAMPIL
*/
class view
{
    protected $db;
    public function __construct($db)
    {
        $this->db = $db;
    }

    public function member()
    {
        $sql = "select member.*, login.*
                from member inner join login on member.id_member = login.id_member";
        $row = $this-> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetchAll();
        return $hasil;
    }

    public function member_edit($id)
    {
        $sql = "select member.*, login.*
                from member inner join login on member.id_member = login.id_member
                where member.id_member= ?";
        $row = $this-> db -> prepare($sql);
        $row -> execute(array($id));
        $hasil = $row -> fetch();
        return $hasil;
    }

    public function toko()
    {
        $sql = "select*from toko where id_toko='1'";
        $row = $this-> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetch();
        return $hasil;
    }
    public function kategori()
{
    $sql = "SELECT * FROM kategori ORDER BY id_kategori DESC"; // TAMBAH ORDER BY
    $row = $this-> db -> prepare($sql);
    $row -> execute();
    $hasil = $row -> fetchAll();
    return $hasil;
}
    

    public function supplier()
    {
        $sql = "select*from supplier";
        $row = $this-> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetchAll();
        return $hasil;
    }

   public function produk()
{
    $sql = "SELECT 
                produk.*, 
                kategori.nama_kategori as nama_kategori,
                supplier.nama_supplier as nama_supplier,
                supplier.telepon as telepon_supplier,
                supplier.alamat as alamat_supplier
            FROM produk
            LEFT JOIN kategori ON produk.id_kategori = kategori.id_kategori
            LEFT JOIN supplier ON produk.id_supplier = supplier.id_supplier
            ORDER BY produk.id DESC";
    $row = $this->db->prepare($sql);
    $row->execute();
    return $row->fetchAll();
}

  public function produk_stok()
{
    $sql = "SELECT produk.*, 
                   kategori.nama_kategori,
                   supplier.nama_supplier
            FROM produk
            INNER JOIN kategori ON produk.id_kategori = kategori.id_kategori
            INNER JOIN supplier ON produk.id_supplier = supplier.id_supplier
            WHERE stok <= 3
            ORDER BY produk.id DESC";
    $row = $this->db->prepare($sql);
    $row->execute();
    return $row->fetchAll();
}

    public function produk_edit($id)
{
    $sql = "SELECT produk.*, 
                   kategori.id_kategori, 
                   kategori.nama_kategori,
                   supplier.id_supplier,
                   supplier.nama_supplier
            FROM produk 
            INNER JOIN kategori ON produk.id_kategori = kategori.id_kategori
            LEFT JOIN supplier ON produk.id_supplier = supplier.id_supplier
            WHERE id_produk=?";
    $row = $this-> db -> prepare($sql);
    $row -> execute(array($id));
    $hasil = $row -> fetch();
    return $hasil;
}

public function produk_cari($cari)
{
    $sql = "SELECT produk.*, 
                   kategori.nama_kategori,
                   supplier.nama_supplier
            FROM produk
            INNER JOIN kategori ON produk.id_kategori = kategori.id_kategori
            INNER JOIN supplier ON produk.id_supplier = supplier.id_supplier
            WHERE produk.id_produk LIKE '%$cari%' 
               OR produk.nama_produk LIKE '%$cari%' 
               OR produk.merk LIKE '%$cari%'";
    $row = $this->db->prepare($sql);
    $row->execute();
    return $row->fetchAll();
}


    public function produk_id()
    {
        $sql = 'SELECT * FROM produk ORDER BY id DESC';
        $row = $this-> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetch();

        $urut = substr($hasil['id_produk'], 2, 3);
        $tambah = (int) $urut + 1;
        if (strlen($tambah) == 1) {
            $format = 'KT00'.$tambah.'';
        } elseif (strlen($tambah) == 2) {
            $format = 'KT0'.$tambah.'';
        } else {
            $ex = explode('KT', $hasil['id_produk']);
            $no = (int) $ex[1] + 1;
            $format = 'KT'.$no.'';
        }
        return $format;
    }

    public function kategori_edit($id)
    {
        $sql = "select*from kategori where id_kategori=?";
        $row = $this-> db -> prepare($sql);
        $row -> execute(array($id));
        $hasil = $row -> fetch();
        return $hasil;
    }

   public function supplier_edit($id)
{
    $sql = "SELECT * FROM supplier WHERE id_supplier = ?";
    $row = $this->db->prepare($sql);
    $row->execute(array($id));
    return $row->fetch();
}


    public function kategori_row()
    {
        $sql = "select*from kategori";
        $row = $this-> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> rowCount();
        return $hasil;
    }

    public function produk_row()
    {
        $sql = "select*from produk";
        $row = $this-> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> rowCount();
        return $hasil;
    }

     public function supplier_row()
    {
        $sql = "select*from supplier";
        $row = $this-> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> rowCount();
        return $hasil;
    }

    public function produk_stok_row()
    {
        $sql ="SELECT SUM(stok) as jml FROM produk";
        $row = $this-> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetch();
        return $hasil;
    }

    public function produk_beli_row()
    {
        $sql ="SELECT SUM(harga_beli) as beli FROM produk";
        $row = $this-> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetch();
        return $hasil;
    }

    public function jual_row()
    {
        $sql ="SELECT SUM(jumlah) as stok FROM detail_transaksi";
        $row = $this-> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetch();
        return $hasil;
    }

   public function jual()
{
    $sql ="SELECT detail_transaksi.*, produk.id_produk, produk.nama_produk, produk.harga_beli
           FROM detail_transaksi
           LEFT JOIN produk ON produk.id_produk = detail_transaksi.id_produk
           WHERE detail_transaksi.periode = ?
           ORDER BY detail_transaksi.id_detail DESC";

    $row = $this->db->prepare($sql);
    $row->execute(array(date('m-Y')));
    $hasil = $row->fetchAll();
    return $hasil;
}


    public function periode_jual($periode)
    {
        $sql ="SELECT detail_transaksi.* , produk.id_produk, produk.nama_produk, produk.harga_beli
                 from detail_transaksi 
                left join produk on produk.id_produk=detail_transaksi.id_produk 
                WHERE detail_transaksi.periode = ? 
                ORDER BY id_detail ASC";
        $row = $this-> db -> prepare($sql);
        $row -> execute(array($periode));
        $hasil = $row -> fetchAll();
        return $hasil;
    }

    public function hari_jual($hari)
    {
        $ex = explode('-', $hari);
        $monthNum  = $ex[1];
        $monthName = date('F', mktime(0, 0, 0, $monthNum, 10));
        if ($ex[2] > 9) {
            $tgl = $ex[2];
        } else {
            $tgl1 = explode('0', $ex[2]);
            $tgl = $tgl1[1];
        }
        $cek = $tgl.' '.$monthName.' '.$ex[0];
        $param = "%{$cek}%";
        $sql ="SELECT detail_transaksi.* , produk.id_produk, produk.nama_produk, produk.harga_beli
                 from detail_transaksi 
                LEFT JOIN produk ON produk.id_produk = detail_transaksi.id_produk
                WHERE detail_transaksi.tanggal_input LIKE ? 
                ORDER BY id_detail ASC";
        $row = $this-> db -> prepare($sql);
        $row -> execute(array($param));
        $hasil = $row -> fetchAll();
        return $hasil;
    }

   public function transaksi()
{
    $sql = "SELECT transaksi.*, produk.nama_produk 
            FROM transaksi
            LEFT JOIN produk ON produk.id_produk = transaksi.id_produk
            ORDER BY transaksi.id_transaksi DESC";
    $row = $this->db->prepare($sql);
    $row->execute();
    $hasil = $row->fetchAll();
    return $hasil;
}


    public function jumlah()
    {
        $sql ="SELECT SUM(total) as bayar FROM transaksi";
        $row = $this -> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetch();
        return $hasil;
    }

    public function jumlah_detail_transaksi()
    {
        $sql ="SELECT SUM(total) as bayar FROM detail_transaksi";
        $row = $this -> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetch();
        return $hasil;
    }

    public function jml()
    {
        $sql ="SELECT SUM(harga_beli*stok) as byr FROM produk";
        $row = $this -> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetch();
        return $hasil;
    }
    // Ambil data untuk chart penjualan (nama produk + jumlah terjual)
public function kategori_chart()
{
    $sql = "SELECT nama_produk, jumlah_terjual FROM produk ORDER BY nama_produk ASC";
    $stmt = $this->db->prepare($sql);
    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC); // array associative
    return $data; // array of ['nama_produk'=>..., 'jumlah_terjual'=>...]
}

// Ambil data untuk chart stok (nama produk + stok)
public function stok_chart()
{
    $sql = "SELECT nama_produk, stok FROM produk ORDER BY nama_produk ASC";
    $stmt = $this->db->prepare($sql);
    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC); // array associative
    return $data; // array of ['nama_produk'=>..., 'stok'=>...]
}

}
