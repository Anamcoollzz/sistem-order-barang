<?php
include "config/koneksi.php";
session_start();
$username = $_SESSION['username'];
$KodePelanggan = 'id_user';

// data Kode di URL harus ada
if(isset($_GET['Kode'])) {
	// Membaca Kode (No Pemesanan)
	$Kode	= $_GET['Kode'];
	
	// Sql membaca data Pemesanan utama sesuai Kode yang dipilih
	$mySql 	= "SELECT tbl_pesan.*, tbl_user.nama_user
			  FROM tbl_pesan
			  LEFT JOIN tbl_user ON tbl_pesan.id_user= tbl_user.id_user 
			  WHERE tbl_pesan.id_user='$KodePelanggan' AND tbl_pesan.id_pesan ='$Kode'";
	$myQry = mysqli_query($kon,$mySql);
	$myData= mysqli_fetch_array($myQry);
} 
else {
	// Jika data Kode di URL tidak terbaca
	echo "<meta http-equiv='refresh' content='0; url=?open=Transaksi-Tampil'>";
}
?>

<!DOCTYPE html>
<html lang="zxx" class="no-js">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,400,300,500,600,700" rel="stylesheet"> 
    <link rel="stylesheet" href="css/linearicons.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/jquery-ui.css">                
    <link rel="stylesheet" href="css/nice-select.css">                          
    <link rel="stylesheet" href="css/animate.min.css">
    <link rel="stylesheet" href="css/owl.carousel.css">             
    <link rel="stylesheet" href="css/main.css">
    <link href="css/metro-bootstrap.css" rel="stylesheet">
    <link href="css/metro-bootstrap-responsive.css" rel="stylesheet">
    <link href="css/iconFont.css" rel="stylesheet">
    <link href="css/docs.css" rel="stylesheet">
    <script src="js/jquery/jquery.min.js"></script>
    <script src="js/jquery/jquery.widget.min.js"></script>
    <script src="js/jquery/jquery.mousewheel.js"></script>
    <script src="js/load-metro.js"></script>
    <script src="js/docs.js"></script>
    <style>
    </style>
<title>Detail Pesanan</title>
</head>
<body class="metro">
    <header class="bg-darkCobalt" data-load="atasan.php"></header>
            <section class="about-banner relative">
                <div class="overlay overlay-bg"></div>
                <div class="container">             
                    <div class="row d-flex align-items-center justify-content-center">
                        <div class="about-content col-lg-12">
                            <h1 class="text-white">
                                Detail Pesanan          
                            </h1><br><br><br>
                        </div>  
                    </div>
                </div>
            </section>
            <section class="destinations-area">
                <div class="container">
                    <div class="row d-flex justify-content-center">
                        <div class="menu-content pb-40 col-lg-8">
                            <div class="title text-center"><br>
                                <h1 class="mb-100"><b><font color="black">Pembayaran</font></b></h1>
                                
                                <p>Pembayaran Bisa Ke<br>
                                    BCA : 3120618040 a/n Alaina Atau<br>Mandiri : 1110005416478 a/n Alaina</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
             
            <div class="panel-body col-lg-12">
                        <div class="table-responsive">
                <table class="table table-hover table striped">
                    <thead>
                        <tr class="info fg-white">
                            <td ><strong>No</strong></td>
                            <td ><strong>ID Barang</strong></td>
                            <td ><strong>Nama Barang </strong></td>
                            <td ><strong>Harga (Rp)</strong></td>
                            <td ><strong>Jumlah</strong></td>
                            <td ><strong>Total (Rp)</strong></td>
                        </tr>
                    </thead>
                    
                    <tbody>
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
    $subTotal   = $tampilData['harga'] * $tampilData['jumlah'];
    
    // Menjumlah total semua harga 
    $totalHarga   = $totalHarga + $subTotal;  
    
    // Menjumlah item barang
    $totalBarang  = $totalBarang + $tampilData['jumlah'];
  ?>
  <tr>
    <td><?php echo $no; ?></td>
    <td><?php echo $tampilData['id_barang']; ?></td>
    <td><?php echo $tampilData['namabarang']; ?></td>
    <td>Rp. <?php echo $tampilData['harga']; ?></td>
    <td><?php echo $tampilData['jumlah']; ?> Dus</td>
    <td>Rp. <?php echo $subTotal; ?></td>
  </tr>
  <?php } 
    // Menghitung
    // Total biaya Kirim = Biaya kirim x Total barang
    $totalBiayaKirim = $myData['biaya_kirim'] * $totalBarang;
    
    $totalBayar = $totalHarga + $totalBiayaKirim;  
    
    $digitHp  = substr($myData['no_telepon'],-3); // ambil 3 digit terakhir no HP
    $unik_transfer = substr($totalBayar,0,-3).$digitHp;
  ?>
</tbody>
 <tr>
    <td colspan="4" align="right" ><strong>Total Harga (Rp) : </strong></td>
    <td ><?php echo $totalBarang; ?> Dus</td>
    <td >Rp. <?php echo $totalHarga; ?></td>
  </tr>
</table>
                <center>
            </center>
  <br>
 
<br>
        </div>
    </div> 
    <footer class="dark" data-load="bawahan.php"></footer>
</body>
</html>
