<?php
ob_start();
session_start();

ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
//error_reporting(E_ALL);

if(isset($_SESSION['username'])){

	//koneksi terpusat
	include "config/koneksi.php";
	$username=$_SESSION['username'];
	$query	=mysqli_query($kon,"SELECT * FROM setup_barang WHERE id_barang=".$_GET['id_barang']);
	$tot =$_POST[hargajual] * $_POST[jumlahbeli] ;

	
	if(isset($_POST['Submit']))

		if ($_POST['sisa']<=$_POST['jumlahbeli']) {
			echo " <script>
			alert('Maaf Stok Barang tidak mencukupi untuk dibeli,  Mohon cek Stok Barang yang tersedia dan coba kembali');window.location.href='produk.php';</script>";

		} 

		else {
		mysqli_query($kon,"INSERT INTO tbl_pesan (id_user, id_barang, hargabarang, hargajual, diskon, jumlahbeli, nohp, alamatkirim, tgl_pesan, totalharga, status, waktu1) 
		value ('$_POST[id_user]','$_POST[id_barang]','$_POST[hargabarang]','$_POST[hargajual]','$_POST[diskon]','$_POST[jumlahbeli]','$_POST[nohp]','$_POST[alamatkirim]',NOW(),'$tot','$_POST[status]',NOW())") 
		or die(mysqli_error($kon));
		
		header("location:bookingList.php");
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

<title>Transaksi</title>
</head>

<body class="metro">
	<header class="bg-darkCobalt" data-load="atasan.php"></header>
			<section class="about-banner relative">
				<div class="overlay overlay-bg"></div>
				<div class="container">				
					<div class="row d-flex align-items-center justify-content-center">
						<div class="about-content col-lg-12">
							<h1 class="text-white">
								Transaksi			
							</h1><br><br><br>
						</div>	
					</div>
				</div>
			</section>
			<!-- End banner Area -->	

			  

			<!-- Start destinations Area -->
			<section class="destinations-area">
				<div class="container">
		            <div class="row d-flex justify-content-center">
		                <div class="menu-content pb-40 col-lg-8">
		                    <div class="title text-center"><br>
		                        <h2 class="mb-10"><b><font color="black">Silahkan Lengkapi Form Berikut</font></b></h2>
		                    </div>
		                </div>
		            </div>
		        </div>
		    </section>
	
<?php
	$query	=mysqli_query($kon,"SELECT * FROM tbl_user WHERE username='$username'");
	$tampil	=mysqli_fetch_array($query);

	echo "<script language=\"JavaScript\" src=\"comboBox.js\"></script>";
?>
    
    <!-- ---------------------------------------- ISI TAB ------------------------------------- -->
    <div class="container">
        <div class="grid">
            
		
          
                <form  method="post" action="#" >
                    <center>
                    <div class="row col-lg-4">
                    <fieldset>
                        <lable>Nama Customer</lable>
                        <div class="input-control text" data-role="input-control">
							<input type="hidden" name="id_user" autofocus="" readonly
							 value="<?php echo $tampil['id_user'];?>">
                            <input type="text" name="nama" autofocus="" readonly
							 value="<?php echo $tampil['nama_user'];?>">
                        </div>
                       <lable hidden>ID Barang</lable>
                         <?php
                        	include "config/koneksi.php";
                        	$query	=mysqli_query($kon,"SELECT * FROM setup_barang WHERE id_barang=".$_GET['id_barang']);
							$tampil	=mysqli_fetch_array($query);
							echo "<script language=\"JavaScript\" src=\"comboBox.js\"></script>";
						?>
                        <div class="input-control text" data-role="input-control" hidden>
                            <input type="hidden" name="id_barang" readonly
							 value="<?php echo $tampil['id_barang'];?>">
                            <input type="text" name="id_barang" readonly
							 value="<?php echo $tampil['id_barang'];?>">
                        </div>
                        <lable>Nama Produk</lable>
                        <div class="input-control text" data-role="input-control">
                            <input type="text" name="namabarang" readonly
							 value="<?php echo $tampil['namabarang'];?>">
                        </div>

                        <lable hidden>Harga Barang</lable>
                         <?php
                        	include "config/koneksi.php";
                        	$query	=mysqli_query($kon,"SELECT * FROM setup_barang WHERE id_barang=".$_GET['id_barang']);
							$tampil	=mysqli_fetch_array($query);
							echo "<script language=\"JavaScript\" src=\"comboBox.js\"></script>";
						?>

                        <div class="input-control text" data-role="input-control" hidden>
                            <input type="hidden" name="hargabarang" readonly
							 value="<?php echo $tampil['hargabarang'];?>">
                            <input type="text" name="hargabarang" readonly
							 value="<?php echo $tampil['hargabarang'];?>">
                        </div>

                        <lable hidden>Stok Barang</lable>
                         <?php
                        	include "config/koneksi.php";
                        	$query	=mysqli_query($kon,"SELECT * FROM setup_barang WHERE id_barang=".$_GET['id_barang']);
							$tampil	=mysqli_fetch_array($query);
							echo "<script language=\"JavaScript\" src=\"comboBox.js\"></script>";
						?>

                        <div class="input-control text" data-role="input-control" hidden>
                            <input type="hidden" name="sisa" readonly
							 value="<?php echo $tampil['sisa'];?>">
                            <input type="text" name="sisa" readonly
							 value="<?php echo $tampil['sisa'];?>">
                        </div>

                        <lable>Harga Barang</lable>
                         <?php
                        	include "config/koneksi.php";
                        	$query	=mysqli_query($kon,"SELECT * FROM setup_barang WHERE id_barang=".$_GET['id_barang']);
							$tampil	=mysqli_fetch_array($query);
							echo "<script language=\"JavaScript\" src=\"comboBox.js\"></script>";
						?>

                        <div class="input-control text" data-role="input-control">
                            <input type="hidden" name="hargajual" readonly
							 value="<?php echo $tampil['hargabarang']-(($tampil['diskon'])/100)*$tampil['hargabarang'];?>">
                            <input type="text" name="hargajual" readonly
							 value="<?php echo $tampil['hargabarang']-(($tampil['diskon'])/100)*$tampil['hargabarang'];?>">
                        </div>

                        <lable>Diskon</lable>
                        <div class="input-control text" data-role="input-control">
                            <input type="text" name="diskon" readonly
							 value="<?php echo $tampil['diskon'];?>%" >
                        </div>

                        <lable>Jumlah Beli</lable>
                        <div class="input-control text" data-role="input-control">
                            <input id="jumlahbeli" type="number" min="100" max="501" name="jumlahbeli" required>
                        </div>

                        <lable>No Hp</lable>
                        <div class="input-control text" data-role="input-control">
                            <input id="nohp" type="number" name="nohp" required>
                        </div>

                        <lable>Alamat Kirim</lable>
                        <div class="input-control textarea" data-role="input-control">
                            <textarea id="alamatkirim" type="text" name="alamatkirim" required></textarea>
                        </div>

						<div hidden>
                            <div class="input-control radio" data-role="input-control" hidden>
                                <label>
                                <input type="radio" name="status" value="S1" checked />
                                <span class="check"></span>Transfer
                                </label>
                            </div>
						</div>
                        <input type="submit" name="Submit" value="Next">
                    </fieldset>
                    </div>
		</center>
                    
                </form>
                
                
        </div>
    </div>
    <!-- ---------------------------------------- ISI TAB ------------------------------------- -->
    <footer class="dark" data-load="bawahan.php"></footer>
</body>
</html>
<?php
}else{
	session_destroy();
	header('Location:formRegistrasi.php?status=Silahkan Login');
}
?>