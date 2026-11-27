	<?php 
	error_reporting(0);
	?>
	<nav class="navigation-bar dark">
        <nav class="navigation-bar-content container">
        	<a href="index.html" class="element"><span class="icon-home"></span> BERANDA &trade;</a>
            <span class="element-divider"></span>
                
			<a class="element1 pull-menu" href="#"></a>
			<ul class="element-menu">
				<a class="element brand" href="produk.php">Produk</a>
				<a class="element brand" href="contact.php">Kontak Kami</a>
				<a class="element place-right" href="#">
						<span class="icon-facebook">
						</span>
				</a>
				<a class="element place-right">ALAINA</a>				 
				

	<?php session_start();
	if(isset($_SESSION['username'])){
	?>
				<span class="element-divider place-right"></span>
				<div class="element place-right">                   
					<a class="dropdown-toggle icon-cog" href="#"></a>
					<ul class="dropdown-menu" data-role="dropdown">
						<li><a href="profil.php">Lihat Profil</a></li>
						<li><a href="keranjang_belanja.php">Keranjang Belanja</a></li>
						<li><a href="bookingList.php">Cek Pesanan Anda</a></li>
						<li><a href="ubahpassword.php">Ubah Password</a></li>
						<li class="divider"></li>
						<li><a href="logout.php">Keluar</a></li>
					</ul>
				</div>
				<a href="profil.php" class="element place-right">Selamat datang, <?php echo "$_SESSION[username]"; ?></a>
				<?php
				}else{
				?>
				<span class="element-divider"></span>
				<a href="formRegistrasi.php" class="element">Log in</a>
				<?php
				}
				?>
				
            </ul>
        </nav>
    </nav>