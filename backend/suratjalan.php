<?php session_start();

if(isset($_SESSION['user_admin'])){
    include "../config/koneksi.php";
    include "date_helper.php";
    $username   =$_SESSION['user_admin'];
    $level      =$_SESSION['level'];
    $timestamp = date('d-F-Y');

$KodePelanggan = "id_user";

// data Kode di URL harus ada
if(isset($_GET['Kode'])) {
    // Membaca Kode (No Pemesanan)
    $Kode   = $_GET['Kode'];
    
    // Sql membaca data Pemesanan utama sesuai Kode yang dipilih
    $mySql  = "SELECT tbl_pesan.*, tbl_user.nama_user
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
<title>Cetak Lengkap Transaksi Pemesanan</title>
<link href="style/styles_cetak.css" rel="stylesheet" type="text/css">
</head>
<body onload="window.print()">

<table class="container" border="0" cellspacing="2" cellpadding="3">
  <tr>
    <td width="50%"><h3> Surat Jalan No. 00<?php echo $myData['id_pesan']; ?></h3></td>
    <td></td>
    <td></td>
    <td width="100%" align="right"><h3> Jakarta, <?php echo $myData['tgl_pesan']; ?></h3></td>
  </tr>
  <tr>
    <td width="50%"><h3> No Pol : .......................</h3></td>
    <td></td>
    <td></td>
    <td width="100%" align="right"><h3> Kepada Yth <?php echo $myData['nama_user']; ?></h3></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>

<table class="container" border="0" cellpadding="9" cellspacing="5">
  <tr>
    <td width="500" bgcolor="#CCCCCC" align="center"><strong>Banyaknya</strong></td>
    <td width="900" bgcolor="#CCCCCC" align="center"><strong>Nama Barang </strong></td>

  </tr>
  <?php 
      // Deklarasi variabel
      $subTotal = 0;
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
    $no = 0; 
    while ($tampilData = mysqli_fetch_array($tampilQry)) {
      $no++;
      // Menghitung subtotal harga (harga  * jumlah)
      $subTotal     = $tampilData['harga'] * $tampilData['jumlah'];
      
      // Menjumlah total semua harga 
      $totalHarga   = $totalHarga + $subTotal;  
      
      // Menjumlah item barang
      $totalBarang  = $totalBarang + $tampilData['jumlah'];
  ?>
  <tr>

    <td align="center"><?php echo $tampilData['jumlah']; ?> Dus</td>
    <td align="center"><?php echo $tampilData['namabarang']; ?></td>

  </tr>
  <?php } 

  ?>

</table>
<br>
<br>
<table class="container" border="0" cellspacing="10" cellpadding="3">
  <tr>
    <td width="600"><h4> Yang Menerima,</h4></td>
    <td align="center"><h4> Supir,</h4></td>
    <td></td>
    <td width="600" align="right"><h4> Hormat Kami,</h4></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><h4>..........................</h4></td>
    <td align="center"><h4>..........................</h4></td>
    <td></td>
    <td align="right"><h4>..........................</h4></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>
<?php }?>