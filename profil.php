<?php session_start();

if(isset($_SESSION['username'])){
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

<title>Profile</title>
</head>
<body class="metro">
    <header class="bg-darkCobalt" data-load="atasan.php"></header>
            <section class="about-banner relative">
                <div class="overlay overlay-bg"></div>
                <div class="container">             
                    <div class="row d-flex align-items-center justify-content-center">
                        <div class="about-content col-lg-12">
                            <h1 class="text-white">
                                Profil Anda            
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
                                <h1 class="mb-10"><b><font color="black">Profil Anda</font></b></h1>
                                <p>Ini merupakan data profil anda, anda bisa mengubah data profil anda jika sekiranya ada yang salah.</p>
                            </div>
                        </div>
                    </div>
<?php
	$query	=mysqli_query($kon,"SELECT * FROM tbl_user WHERE username='$username'");
	$tampil	=mysqli_fetch_array($query);
?>
    <center>
    <div class="row col-lg-5">
            <div class="span6">
                <legend><p><h3><?php echo $tampil['nama_user']; ?></h3></p></legend>
            </div>
			<div class="span6">
                <table class="table striped hovered">
                	<tbody>
                    	<tr>
                        	<th class="text-left">Email</th>
                            <th class="text-left"><abbr title="Email tidak dapat dirubah!"><em><?php echo $tampil['email_user']; ?></em></abbr></th>
                        </tr>
						<tr>
                        	<th class="text-left">Tanggal Lahir</th>
                            <th class="text-left"><em><?php echo $tampil['tgl_lahir']; ?></em></th>
                        </tr>
						<tr>
                        	<th class="text-left">Jenis Kelamin</th>
                            <th class="text-left"><em><?php if($tampil['jekel']=='L'){
																echo "Laki-laki"; 
															}else if($tampil['jekel']=='P'){
																echo "Perempuan";
															}else{
																echo "";
															}?></em></th>
                        </tr>
						<tr>
                        	<th class="text-left">Alamat</th>
                            <th class="text-left"><em><?php echo $tampil['alamat']; ?></em></th>
                        </tr>
                    </tbody>
				</table>
				
                <section class="button-area">
                        <a href="editProfil.php" class="genric-btn primary">Ubah</a>
                    </div>
                </div>
            </section>
            </div>
        </div>
    </center>

    </div>
</div>
</section>
</body>
    <br />
    <footer class="dark" data-load="bawahan.php"></footer>
</html>
<?php
}else{
	session_destroy();
	header('Location:formRegistrasi.php?status=Silahkan Login');
}
?>
