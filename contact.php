<!DOCTYPE html>
<html>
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
<title>Kontak Kami</title>
</head>
<body class="metro">
	<header class="bg-darkCobalt" data-load="atasan.php"></header>

	<section class="about-banner relative">
				<div class="overlay overlay-bg"></div>
				<div class="container">				
					<div class="row d-flex align-items-center justify-content-center">
						<div class="about-content col-lg-12">
							<h1 class="text-white">
								Kontak Kami			
							</h1><br><br><br>
						</div>	
					</div>
				</div>
			</section>

				<div class="container">
		            <div class="row d-flex justify-content-center">
		                <div class="menu-content pb-40 col-lg-8">
		                    <div class="title text-center"><br>
		                        <h1>Kontak Kami</h1>
		                        <p>Jika anda mengalami lupa password silahkan hubungi email dibawah ini dan jika ingin menanyakan sesuatu tentang produk silahkan hub email/no telepon dibawah ini.</p>
		                    </div>
		                </div>
		            </div>
		        </div>
    <div class="container">
        <div class="panel" data-role="panel">
            <div class="panel-header bg-darkRed fg-white">
				Contact
            </div>
            <div class="panel-content">
				<?php 
					include "config/koneksi.php";
					$comot=	mysqli_query($kon,"SELECT * FROM contact LIMIT 1");   
					$ngisi=	mysqli_fetch_array($comot);
				?>
			
					<table class="table hovered"ed-re hover
						<tbody>
							<tr class=""><td>Alamat</td><td class="right"><?php echo $ngisi['alamat']; ?></td></tr>
							<tr class=""><td>Kota</td><td class="right"><strong><?php echo $ngisi['kota']; ?></strong></td></tr>
							<tr class=""><td>E-mail</td><td class="right"><strong><?php echo $ngisi['email']; ?></strong></td></tr>
							<tr class=""><td>Telepon</td><td class="right"><strong><?php echo $ngisi['no_tlp']; ?></strong></td></tr>
							<tr class=""><td>Handphone</td><td class="right"><strong><?php echo $ngisi['no_hp']; ?></strong></td></tr>
							<tr class=""><td>Description</td><td class="right"><strong><?php echo $ngisi['content']; ?></strong></td></tr>
						</tbody>
					</table>
				
				</div>
            </div>
        </div>
    </div>
    <br />
    <footer class="dark" data-load="bawahan.php"></footer>
</body>
</html>