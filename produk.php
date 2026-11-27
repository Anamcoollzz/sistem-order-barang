<?php
include "config/koneksi.php";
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
<title>Produk</title>
</head>

<body class="metro">
	<header class="bg-darkCobalt" data-load="atasan.php"></header>
			<section class="about-banner relative">
				<div class="overlay overlay-bg"></div>
				<div class="container">				
					<div class="row d-flex align-items-center justify-content-center">
						<div class="about-content col-lg-12">
							<h1 class="text-white">
								Produk Kami		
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
		                        <h1 class="mb-10"><b><font color="black" >Produk Kami</font></b></h1>

		                        <p>Produk dibawah ini adalah produk yang ada pada CV Yang Shui Abadi, yaitu Alaina Cup,Botol dan Alkali. Silahkan Melihat lihat dan juga lupa untuk membeli ya :)<br><br>Pembayaran Bisa Ke<br>
		                        	BCA : 3120618040 a/n Alaina Atau<br>Mandiri : 1110005416478 a/n Alaina</p>
		                    </div>
		                </div>
		            </div>
					<div class="row">
						<?php 
						include "config/koneksi.php";
						$query=mysqli_query( $kon, "select * from setup_barang order by id_barang");
						while($res = mysqli_fetch_array( $query)) { ?>	
						<div class="col-lg-4">
							<div class="single-destinations">
								<div class="thumb">
                                	<img width="360" height="211" alt="" src="images/<?php echo $res['gambar']; ?>" >
								</div>
								<div class="details" >
									<h4><?php echo $res['namabarang'];?></h4>
									<p>
										<?php echo $res['keterangan'];?>
									</p>
									<ul class="package-list">
										<li class="d-flex justify-content-between align-items-center">
											<span>Harga</span>
											<a style="color: white;" class="price-btn"><?php echo $res['hargabarang']-(($res['diskon'])/100)*$res['hargabarang'];?></a>
											<span>Tersedia</span>
											<a style="color: white;" class="price-btn"><?php echo $res['sisa'];?></a>
										</li>	
										
									<a  
										href="barang_beli.php?id_barang=<?php echo $res['id_barang']; ?>"
											 class="genric-btn success-border small "  >Beli</a>

									</ul>
								</div>
							</div>
						</div><div></div>
								<?php } ?>				
					</div><br>
				</div>	
			</section>
    <footer class="dark" data-load="bawahan.php"></footer>
</body>
</html>