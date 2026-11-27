<?php session_start();

if(isset($_SESSION['username'])){

	//koneksi terpusat
	include "config/koneksi.php";
	$username=$_SESSION['username'];
	

# TOMBOL SIMPAN DIKLIK
if(isset($_POST['btnSimpan'])){

			$arrData = count($_POST['txtJum']); 
			$qty = 1;
			for ($i=0; $i < $arrData; $i++) {
				# Melewati biar tidak 0 atau minus
				if ($_POST['txtJum'][$i] >= $_POST['txtSisa'][$i]) {
					echo " <script>
			alert('Maaf Stok Barang tidak mencukupi, Silahkan memberitau bagian gudang untuk tambah stok');window.location.href='keranjang_belanja.php';</script>";
				}
				else {
					$qty = $_POST['txtJum'][$i];
				}
							
				# Simpan Perubahan
				$id_barang	= $_POST['txtKodeH'][$i];
				$tanggal	= date('Y-m-d');
				$jam		= date('G:i:s');
				
				$sql = "UPDATE tmp_keranjang SET jumlah='$qty', tanggal='$tanggal' 
						WHERE id_barang='$id_barang' AND username='$username'";
				$query = mysqli_query($kon,$sql);
			}
		
	// Refresh
		
}
# MEMERIKSA DATA DALAM KERANJANG
$cekSql = "SELECT * FROM tmp_keranjang";
$cekQry = mysqli_query($kon,$cekSql) or die (mysql_error());
$cekQty = mysqli_num_rows($cekQry);
if($cekQty < 1){
	echo "<br><br>";
	echo "<center>";
	echo "<b> KERANJANG BELANJA KOSONG </b>";
	echo "<center>";
	
	// Jika Keranjang masih Kosong, maka halaman Refresh ke data Barang
	echo "<meta http-equiv='refresh' content='2; url=produk.php'>";
	exit;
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
<title>Keranjang Belanja</title>
</head>
<body class="metro">
    <header class="bg-darkCobalt" data-load="atasan.php"></header>
            <section class="about-banner relative">
                <div class="overlay overlay-bg"></div>
                <div class="container">             
                    <div class="row d-flex align-items-center justify-content-center">
                        <div class="about-content col-lg-12">
                            <h1 class="text-white">
                                Keranjang Belanja            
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
            <form action="<?php $_SERVER['PHP_SELF']; ?>" method="post" name="form1" target="_self">
				<table class="table table-hover table striped">
                	<thead>
                    	<tr class="info fg-white">
                            <td class="text-center">Nama Barang</td>
                            <td class="text-center">Harga</td>
                            <td class="text-center">Jumlah Beli</td>
                            <td class="text-center">Total Harga</td>
                            <td class="text-center">Aksi</td>
                        </tr>
                    </thead>
                    
                    <tbody>
                    <?php
						// Menampilkan data Barang dari tmp_keranjang (Keranjang Belanja)
						$mySql = "SELECT * FROM tmp_keranjang,setup_barang, tbl_user WHERE tmp_keranjang.id_barang=setup_barang.id_barang AND tmp_keranjang.username=tbl_user.username";
						$myQry = mysqli_query($kon,$mySql) or die ("Gagal SQL".mysql_error());
						$total = 0; $grandTotal = 0;
						$no	= 0;
						while ($myData = mysqli_fetch_array($myQry)) {
						  $no++;
						  // Menghitung sub total harga
						  $total 		= $myData['harga'] * $myData['jumlah'];
						  $grandTotal	= $grandTotal + $total;
						  
						  // Menampilkan gambar
						  if ($myData['gambar']=="") {
								$fileGambar = "img-barang/noimage.jpg";
						  }
						  else {
								$fileGambar	= $myData['gambar'];
						  }
						  
						  #Kode Barang
						  $Kode = $myData['id_barang'];
					?>
                    	<tr>
                            <td class="text-center"><?php echo $myData['namabarang']; ?></td>
                            <td class="text-center"><?php echo $myData['harga']; ?> IDR</td>
                            <td >
                            	<center><input name="txtJum[]" type="number" value="<?php echo $myData['jumlah']; ?>" min="100" size="2" maxlength="3"></center>
        						<input name="txtKodeH[]" type="hidden" value="<?php echo $myData['id_barang']; ?>">
        						<input name="txtSisa[]" type="hidden" value="<?php echo $myData['sisa']; ?>"></td>
                            <td class="text-center"><?php echo $total; ?> IDR</td>
                            <td class="text-center">
                            	<a class="button" href="hapuskeranjangbelanja.php?id=<?php echo $myData['id'];?>" onclick="return confirm('Apa anda yakin ingin menghapus data pesanan ini?')" data-hint="Hapus Data Pesanan">Hapus </a>
							</td>
                        </tr>
                        
                
					<?php } ?>
				    <tr>
				      <td class="text-center">&nbsp;</td>
				      <td>&nbsp;</td>
				      <td class="text-center"><strong>GRAND TOTAL   : </strong></td>
				      <td class="text-center"> <strong><?php echo $grandTotal; ?> IDR</strong> </td>
				      <td><center><input name="btnSimpan" type="submit" value=" Ubah Jumlah Beli"></td></center>
				    </tr>
				    
                    </tbody>   
                </table>
            </form>
                <center>
			  <table>
			    <tr> 
			      <td width="21%" align="center"><a href="transaksi_proses.php"><input type="button" name="Button" value="Checkout"></td>
			      	<td>Tombol <strong>Ubah Jumlah Beli</strong>, klik tombol ini jika Anda ingin menambahkan atau mengubah jumlah beli.</td>
			    </tr>
			    <tr> 
			      <td align="center">
				  </td>
			      
			    </tr>
			    <tr> 
			      <td align="center">
				  </td>
			      <td>Tombol <strong>Checkout</strong>, klik tombol ini jika Anda sudah selesai memilih Barang dan ingin melanjutkan 
			        transaksi selanjutnya.</td>
			    </tr>
			  </table>
			</center>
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