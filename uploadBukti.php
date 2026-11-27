<?php session_start();

if(isset($_SESSION['username'])){
	include "config/koneksi.php";
	$username=$_SESSION['username'];
	if(isset($_POST['Submit']))
	{
		$nama_file   = $_FILES['bukti']['name'];
		$lokasi_file = $_FILES['bukti']['tmp_name'];
		if(!empty($lokasi_file)){
			move_uploaded_file($lokasi_file, "images/$nama_file");
			
			$query = mysqli_query($kon,"INSERT INTO tbl_bukti (id_pesan, file, tgl_upload, waktu2) VALUE ('".$_GET[id]."','$nama_file',NOW(),NOW())");
			
			if($query){
				header("location:uploadBukti.php?status=Anda Berhasil Upload Bukti Pembayaran");
			}
		}	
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

<title>Upload Bukti Pembayaran</title>
</head>

<body class="metro">
	<header class="bg-darkCobalt" data-load="atasan.php"></header>
			<section class="about-banner relative">
				<div class="overlay overlay-bg"></div>
				<div class="container">				
					<div class="row d-flex align-items-center justify-content-center">
						<div class="about-content col-lg-11">
							<h1 class="text-white">
								Upload Bukti Pembayaran			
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
		                        <h2 class="mb-10"><b><font color="black">Silahkan Upload Bukti Pembayaran</font></b></h2>
		                    </div>
		                </div>
		            </div>
		        </div>
		    </section>
	<div class="container grid">
	    <center>
		<div class="row col-lg-4">
			
				<p><strong><?php  if(isset($_GET['status'])){ echo "&laquo; ".$_GET['status']." &raquo;"; }?></strong></p><br />
				<p>Upload bukti bahwa anda telah melakukan pembayaran. Bukti yang diupload hanya berupa gambar (jpg, png, gif).</p>
				<form name="formUploadBukti" method="post" action="#" enctype="multipart/form-data">
					<div class="input-control text" data-role="input-control" >
						<input type="file" name="bukti" >
						<button class="btn-upload"></button>
					</div>
					<input type="submit" name="Submit" value="Kirim" class="genric-btn success">
				</form>
			
		</div>
		</center>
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