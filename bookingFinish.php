<?php
include "config/koneksi.php";
session_start();
$username = $_SESSION['username'];
$KodePelanggan = "id_user";


// data Kode di URL harus ada
if(isset($_GET['Kode'])) {
	// Membaca Kode (No Pemesanan)
	$Kode	= $_GET['Kode'];
	
	// Sql membaca data Pemesanan utama sesuai Kode yang dipilih
	$mySql 	= "SELECT tbl_pesan.*, tbl_user.nama_user
			  FROM tbl_pesan
			  LEFT JOIN tbl_user ON tbl_pesan.id_user= tbl_user.id_user 
			  WHERE tbl_pesan.id_user=tbl_user.id_user AND tbl_pesan.id_pesan ='$Kode'";
	$myQry = mysqli_query($kon,$mySql);
	$myData= mysqli_fetch_array($myQry);
} 
else {
	// Jika data Kode di URL tidak terbaca
	echo "<meta http-equiv='refresh' content='0; url=?open=Transaksi-Tampil'>";
}
?>
<html>
<head>
<title>Cetak Kwitansi</title>
<link href="style/styles_cetak.css" rel="stylesheet" type="text/css">
</head>
<body onload="window.print()">
<center>
<h2> Kwitansi Pembayaran</h2><h4>
Kp. Batu Tapak RT. 002 RW. 04 Kel Pedurenan
Kec. Gudung Sindur, BOGOR - JAWA BARAT</h4>
</center>
<br>
<table class="container" border="0" cellspacing="2" cellpadding="3">
  <tr>
    <td width="30%"><strong>ID Pemesanan</strong></td>
    <td width="3%"><strong>:</strong></td>
    <td width="67%">YSA00<?php echo $myData['id_pesan']; ?> </td>
  </tr>
  <tr>
    <td><strong>Tgl. Pemesanan </strong></td>
    <td><strong>:</strong></td>
    <td> <?php echo $myData['tgl_pesan']; ?> </td>
  </tr>
  <tr>
    <td><strong>ID Pelanggan</strong></td>
    <td><strong>:</strong></td>
    <td><?php echo $myData['id_user']; ?></td>
  </tr>
  <tr>
    <td><strong>Nama Pelanggan</strong></td>
    <td><strong>:</strong></td>
    <td><?php echo $myData['nama_user']; ?></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><strong>Nama Penerima</strong></td>
    <td><strong>:</strong></td>
    <td><?php echo $myData['nama_user']; ?></td>
  </tr>
  <tr>
    <td><strong>Alamat Penerima</strong></td>
    <td><strong>:</strong></td>
    <td><?php echo $myData['alamatkirim']; ?></td>
  </tr>
  <tr>
    <td><strong>No. Telepon </strong></td>
    <td><strong>:</strong></td>
    <td><?php echo $myData['nohp']; ?></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><strong>Status Bayar </strong></td>
    <td><strong>:</strong></td>
    <td><strong><?php
                                if($myData['status']=='S2'){ echo "Lunas";
                                }else{
                                    echo "";      
                                }
                                ?></strong></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>

<table width="761" border="0" cellpadding="2" cellspacing="0">
  <tr>
    <td width="23" align="center"  bgcolor="#CCCCCC"><strong>No</strong></td>
    <td width="76" align="center" bgcolor="#CCCCCC"><strong>ID Barang</strong></td>
    <td width="200" align="center" bgcolor="#CCCCCC"><strong>Nama Barang </strong></td>
    <td width="132" align="right" bgcolor="#CCCCCC"><strong>Harga (Rp)</strong></td>
    <td width="100" align="center" bgcolor="#CCCCCC"><strong>Jumlah</strong></td>
    <td width="122"  align="right" bgcolor="#CCCCCC"><strong>Total (Rp)</strong></td>
  </tr>
  <?php 
	  // Deklarasi variabel
	  $subTotal	= 0;
	  $totalBarang = 0;
	  $totalBiayaKirim = 0;
	  $totalHarga = 0;
	  $totalBayar =0;
	  $unik_transfer =0;
	  
	  // SQL Menampilkan data Barang yang dipesan
	$tampilSql = "SELECT setup_barang.namabarang, transaksi_detail.*
				FROM tbl_pesan, transaksi_detail
				LEFT JOIN setup_barang ON transaksi_detail.id_barang=setup_barang.id_barang
				WHERE tbl_pesan.id_pesan=transaksi_detail.id_pesan
				AND tbl_pesan.id_pesan='$Kode'
				ORDER BY transaksi_detail.id_barang";
	$tampilQry = mysqli_query($kon,$tampilSql) or die ("Gagal SQL".mysqli_error());
	$no	= 0; 
	while ($tampilData = mysqli_fetch_array($tampilQry)) {
	  $no++;
	  // Menghitung subtotal harga (harga  * jumlah)
	  $subTotal		= $tampilData['harga'] * $tampilData['jumlah'];
	  
	  // Menjumlah total semua harga 
	  $totalHarga 	= $totalHarga + $subTotal;  
	  
	  // Menjumlah item barang
	  $totalBarang	= $totalBarang + $tampilData['jumlah'];
  ?>
  <tr>
    <td align="center"><?php echo $no; ?></td>
    <td align="center"><?php echo $tampilData['id_barang']; ?></td>
    <td align="center"><?php echo $tampilData['namabarang']; ?></td>
    <td align="right">Rp. <?php echo $tampilData['harga']; ?></td>
    <td align="center"><?php echo $tampilData['jumlah']; ?> Dus</td>
    <td align="right">Rp. <?php echo $subTotal; ?></td>
  </tr>
  <?php } 

  ?>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td align="right">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="5" align="right" bgcolor="#F5F5F5"><strong>Total Harga (Rp) : </strong></td>
    <td align="right" bgcolor="#F5F5F5">Rp. <?php echo $totalHarga; ?></td>
  </tr>
</table>
</body>
</html>
