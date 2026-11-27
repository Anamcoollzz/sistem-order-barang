<?php session_start();

if(isset($_SESSION['username'])){

    //koneksi terpusat
    include "config/koneksi.php";
    $username=$_SESSION['username'];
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
<title>Cek Pesanan</title>
</head>
<body class="metro">
    <header class="bg-darkCobalt" data-load="atasan.php"></header>
            <section class="about-banner relative">
                <div class="overlay overlay-bg"></div>
                <div class="container">             
                    <div class="row d-flex align-items-center justify-content-center">
                        <div class="about-content col-lg-12">
                            <h1 class="text-white">
                                Cek Pesanan           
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
                            <td><strong>No</strong></td>
                            <td><strong>No. Pesan </strong></td>
                            <td><strong>Tanggal</strong></td>
                            <td><strong>Nama Penerima </strong></td>
                            <td><strong>Total Jumlah Beli</strong></td>
                            <td><strong>Total Harga   (Rp)</strong></td>
                            <td><strong>Status</strong></td>
                            <td><strong>Tools</strong></td>
                        </tr>
                    </thead>
                    
                    <tbody>
                      <?php
  // Deklrasi variabel
    $biayaKirim = 0;
    $totalBayar     = 0;
    $digitHp    = "";
    $unikTransfer   = 0;
  
  // Menampilkan semua data Pesanan Lunas (yang sudah lunas)
  $mySql = "SELECT tbl_pesan.*, tbl_user.nama_user
              FROM tbl_pesan
              LEFT JOIN tbl_user ON tbl_pesan.id_user= tbl_user.id_user
              WHERE username='$username' ORDER BY id_pesan";
  $myQry = @mysqli_query($kon,$mySql) or die ("Gagal query".mysqli_error());
  $nomor = 0;
  while ($myData =mysqli_fetch_array($myQry)) {
    $nomor++;
    $Kode = $myData['id_pesan'];
    
    // Deklarasi variabel data
    $diskonHarga    = 0;
    $hargaDiskon    = 0;
    $totalHarga     = 0;
    $totalBarang    = 0;
    
    // Menampilkan data di pemesanan_item
    $hitungSql  = "SELECT SUM(harga * jumlah) As total_harga,
                SUM(jumlah) As total_barang FROM transaksi_detail WHERE id_pesan='$Kode'";
    $hitungQry  = mysqli_query($kon,$hitungSql) or die ("Gagal query 2 ".mysqli_error());
    $hitungData = mysqli_fetch_array($hitungQry);
    
    $totalHarga     = $hitungData['total_harga'];
    $totalBarang    = $hitungData['total_barang'];
    
    
 
    
    // Mengambil 3 digit terakhir nomor HP
    $digitHp    = substr($myData['nohp'],-3);
    
    // Membuat nominal transfer
    $unikTransfer = substr($totalBayar,0,-3).$digitHp;
    ?>
    <tr> 
      <td><?php echo $nomor; ?></td>
      <td>YSA00<?php echo $myData['id_pesan']; ?></td>
      <td><?php echo $myData['tgl_pesan']; ?></td>
      <td><?php echo $myData['nama_user']; ?></td>
      <td><?php echo $totalBarang; ?> Dus</td>
      <td ><?php echo $totalHarga; ?> IDR</td>
      <td><?php
                                $now= date("Y-m-d");
                                if($myData['status']=='S2'){
                                ?>
                                <a class="button" target="_blank" href="bookingFinish.php?Kode=<?php echo $Kode; ?>" >Cetak Kwitansi</a>
                                <?php
                                }else{
                                    echo "Menunggu";
                                ?>
                                    <br /><a class="button" href="uploadBukti.php?id=<?php echo $myData[0]; ?>" data-hint="Upload Bukti Pembayaran">Upload Bukti</a>
                                <?php
                                }
                                ?>
                                </td>
      <td ><a href="transaksi_lihat.php?Kode=<?php echo $Kode; ?>" alt="Lihat Data">Lihat Data</a>      </td>
    </tr>
  <?php } ?>
</tbody>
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
<?php
}else{
    session_destroy();
    header('Location:formRegistrasi.php?status=Silahkan Login');
}
?>
