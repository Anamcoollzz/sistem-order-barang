<?php session_start();

if(isset($_SESSION['username'])){

    //koneksi terpusat
    include "config/koneksi.php";
    $username=$_SESSION['username'];

# MEMERIKSA DATA DALAM KERANJANG
$cekSql = "SELECT * FROM tmp_keranjang WHERE username='$username'";
$cekQry = mysqli_query($kon,$cekSql) or die (mysqli_error());
$cekQty = mysqli_num_rows($cekQry);
if($cekQty < 1){
	echo "<br><br>";
	echo "<center>";
	echo "<b> BELUM ADA TRANSAKSI </b>";
	echo "<center>";
	
	// Jika Keranjang masih Kosong, maka halaman Refresh ke data Barang
	echo "<meta http-equiv='refresh' content='2; url=produk.php>";
	exit;
}

# SAAT TOMBOL SIMPAN DIKLIK, Masuk ke proses simpan data
if(isset($_POST['btnSimpan'])){
	# Baca Variabel Form
	$id_pesan = $_POST['id_pesan'];
	$id_user = $_POST['id_user'];
	$id_barang = $_POST['id_barang'];
	$nohp	= $_POST['nohp'];
	$alamatkirim	= $_POST['alamatkirim'];

	# JIKA ADA PESAN ERROR DARI VALIDASI
	if (count($pesanError)>=1 ){
		echo "<img src='images/attention.png'> <br><hr>";
			$noPesan=0;
			foreach ($pesanError as $indeks=>$pesan_tampil) { 
			$noPesan++;
				echo "&nbsp;&nbsp; $noPesan. $pesan_tampil<br>";	
			} 
		echo " <br>"; 
	}
	else {
		# SIMPAN DATA KE DATABASE. Jika tidak menemukan pesan error, simpan data ke database	
		# SIMPAN DATA IDENTITAS PENGIRIMAN KE DATABASE
		$mySql	= "INSERT INTO tbl_pesan (id_pesan, id_user, nohp, alamatkirim, tgl_pesan, status, waktu1)
					VALUES('$id_pesan', '$id_user', '$nohp','$alamatkirim',NOW(),'S1',NOW())";
		$myQry	= mysqli_query($kon,$mySql) or die ("Gagal query 1".mysqli_error());
		if($myQry){
			// Membaca data dari TMP (Kantong belanja)
			$bacaSql	= "SELECT * FROM tmp_keranjang WHERE username='$username'";
			$bacaQry	= mysqli_query($kon,$bacaSql) or die ("Gagal query 2".mysqli_error());
			while ($bacaData = mysqli_fetch_array($bacaQry)) {
				// Simpan data dari Keranjang belanja ke Pemesanan_Item
				$id_barang 	= $bacaData['id_barang'];
				$harga	= $bacaData['harga'];
				$jumlah	= $bacaData['jumlah'];
				
				$simpanSql="INSERT INTO transaksi_detail(id_tdetail,id_pesan, id_barang, harga, jumlah) 
							VALUES('', '$id_pesan','$id_barang', '$harga', '$jumlah')";
				mysqli_query($kon,$simpanSql) or die ("Gagal query simpan".mysqli_error());
			}
			
			// Kosongkan data Keranjang milik Pelanggan 
			$hapusSql	= "DELETE FROM tmp_keranjang WHERE username='$username'";
			mysqli_query($kon,$hapusSql) or die ("Gagal query hapus keranjang".mysqli_error());
			
			// Refresh
			echo "<meta http-equiv='refresh' content='0; url=bookingList.php'>";
		}
		exit;
	}	
} // End if($_POST) 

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
<title>Konfirmasi Pesanan</title>
</head>
<body class="metro">
    <header class="bg-darkCobalt" data-load="atasan.php"></header>
            <section class="about-banner relative">
                <div class="overlay overlay-bg"></div>
                <div class="container">             
                    <div class="row d-flex align-items-center justify-content-center">
                        <div class="about-content col-lg-12">
                            <h1 class="text-white">
                                Konfirmasi Pesanan           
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
                    		<td class="text-center">No</td>
                            <td class="text-center">Nama Barang</td>
                            <td class="text-center">Harga</td>
                            <td class="text-center">Jumlah Beli</td>
                            <td class="text-center">Total Harga</td>
                        </tr>
                    </thead>
                    
                    <tbody>
                      <?php
						  	// buat variabel data
							$subTotal	= 0;
							$totalHarga	= 0;
							$totalBarang = 0;
							
						  // Menampilkan daftar barang yang sudah dipilih (ada d Keranjang)
							$mySql = "SELECT setup_barang.namabarang, tmp_keranjang.*
									FROM tmp_keranjang
									LEFT JOIN setup_barang ON tmp_keranjang.id_barang=setup_barang.id_barang
									WHERE setup_barang.id_barang=tmp_keranjang.id_barang AND tmp_keranjang.username='$username' 
									ORDER BY tmp_keranjang.id";
							$myQry = mysqli_query($kon,$mySql) or die ("Gagal SQL".mysql_error());
							$nomor	= 0;
							while ($myData = mysqli_fetch_array($myQry)) {
							  $nomor++;
							  // Mendapatkan total harga (harga * jumlah)
							  $subTotal= $myData['harga'] * $myData['jumlah']; 
							  
							  // Mendapatkan total harga  dari seluruh  barang
							  $totalHarga = $totalHarga + $subTotal; 
							  
							  // Mendapatkan total barang
							  $totalBarang = $totalBarang + $myData['jumlah']; 
						  ?>
 
                    	<tr>
                    		<td class="text-center"><?php echo $nomor; ?></td>
                            <td class="text-center"><?php echo $myData['namabarang']; ?></td>
                            <td class="text-center"><?php echo $myData['harga']; ?> IDR</td>
                            <td class="text-center"><?php echo $myData['jumlah']; ?> Dus</td>
                            <td class="text-center"><?php echo $subTotal; ?> IDR</td>
                        </tr>
                
					<?php } ?>
				    <tr>
				      <td class="text-center">&nbsp;</td>
				      <td>&nbsp;</td>
				      <td class="text-center"><strong>GRAND TOTAL   : </strong></td>
				      <td class="text-center"> <strong><?php echo $totalBarang; ?> Dus</strong> </td>
				      <td class="text-center"> <strong><?php echo $totalHarga; ?> IDR</strong> </td>
				    </tr>

                 
                    </tbody>   
                </table>
                <center>
			</center>
  <br>

  <form name="form1" method="post" action="<?php $_SERVER['PHP_SELF']; ?>">
  <table class="table table-hover table striped">

    <tr class="info fg-white"> 
      <td height="22" colspan="3"><b> ALAMAT TUJUAN PENGIRIMAN BARANG </b></td>
    </tr>
      <?php

		$kd = "" ;
		$qry = mysqli_query($kon,"select max(id_pesan) as id_pesan from tbl_pesan where id_pesan like '$kd%' ");
		$dt = mysqli_fetch_array($qry);
		$ambil = $dt['id_pesan'];
		$no = $ambil;
		$urut = $no + 1;
		$new = $kd . sprintf("%01s", $urut);
	?>


	<label hidden>ID Pesan</label>
			<input name="id_pesan" type="hidden" class="form-control" value="<?php echo $new; ?>" readonly /><p><p>

    <lable hidden>Barang</lable>
        <?php
        include "config/koneksi.php";
        $query	=mysqli_query($kon,"SELECT * FROM setup_barang WHERE id_barang=id_barang");
		$tampil	=mysqli_fetch_array($query);
		?>
    <div class="input-control text" data-role="input-control" >
        <input type="hidden" name="id_barang" readonly value="<?php echo $tampil['id_barang'];?>">
            <input type="hidden" name="id_barang" readonly value="<?php echo $tampil['id_barang'];?>">
    </div>
    <tr> 
      <td width="426"><b style="color: black;">&nbsp;&nbsp;No Telepon</b></td>
      <td width="5"><strong>:</strong></td>
      <td width="753"><input name="nohp" type="number" minlength="12" size="65" maxlength="100" required></td>
    </tr>
    <tr>
      <td><b style="color: black;">&nbsp;&nbsp;Alamat Pengiriman</b></td>
      <td><strong>:</strong></td>
      <td><textarea name="alamatkirim" cols="50" rows="2" required></textarea></td>
    </tr>
    <lable hidden>ID User</lable>
    <div class="input-control text" data-role="input-control">
        <?php
        $query  =mysqli_query($kon,"SELECT * FROM tbl_user WHERE username='$username'");
        $tampil =mysqli_fetch_array($query);
        echo "<script language=\"JavaScript\" src=\"comboBox.js\"></script>";
        ?>
        <input type="hidden" name="id_user" autofocus="" readonly value="<?php echo $tampil['id_user'];?>">
    </div>

   
    <tr> 
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td><input name="btnSimpan" type="submit" value=" Simpan &amp; Lanjutkan Transaksi " /></td>
    </tr>
  </table>
</form>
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
