<?php session_start();

if(isset($_SESSION['username'])){
	include "config/koneksi.php";
	$username=$_SESSION['username'];
	
	if(isset($_POST['Edit']))
	{
		mysqli_query($kon,"UPDATE tbl_user SET nama_user='$_POST[nama]', tgl_lahir='$_POST[tgl_lahir]', jekel='$_POST[jekel]', alamat='$_POST[alamat]', email_user='$_POST[email]' WHERE id_user= '$_POST[id_user]'");
	
		header('location:profil.php');
	}
?>
<style>
.tengah{
position: relative;
}
</style>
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

<title>Edit Profile</title>
</head>

<body class="metro">
    <header class="bg-darkCobalt" data-load="atasan.php"></header>
            <section class="about-banner relative">
                <div class="overlay overlay-bg"></div>
                <div class="container">             
                    <div class="row d-flex align-items-center justify-content-center">
                        <div class="about-content col-lg-12">
                            <h1 class="text-white">
                                Edit Profile            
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
                                <h1 class="mb-10"><b><font color="black">Edit Profile</font></b></h1>
                                <p>We all live in an age that belongs to the young at heart. Life that is becoming extremely fast, day to.</p>
                            </div>
                        </div>
                    </div>
	<script type="text/javascript" src="admin/tinymce/tinymce.min.js"></script>
	<script type="text/javascript">
	tinymce.init({
			selector: "textarea",

			toolbar1: "undo redo | cut copy paste | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify",
			
			menubar: false,
			toolbar_items_size: 'small',
	});</script>
	
<?php
	$query	=mysqli_query($kon,"SELECT * FROM tbl_user WHERE username='$username'");
	$tampil	=mysqli_fetch_array($query);
?>
    <div class="container">
        <div class="grid">
			<form name="editProfil" method="post" action="#">
			<div class="row">
				<div class="tengah">
                        <lable>Nama Lengkap</lable>
                        <div class="input-control text" data-role="input-control" align="center">
							<input type="hidden" name="id_user" readonly
							 value="<?php echo $tampil['id_user'];?>">
                            <input type="text" name="nama"
							 value="<?php echo $tampil['nama_user'];?>">
							<button class="btn-clear" tabindex="-1"></button>
                        </div>
						<lable>Tanggal Lahir</lable>
                        <div class="input-control text" data-role="input-control">
                            <div class="input-control text" data-role="datepicker" data-format="dd mmmm yyyy" data-effect="fade">
								<input type="text" name="tgl_lahir"
								 value="<?php echo $tampil['tgl_lahir'];?>">
								<span class="btn-date"></span>
                            </div>
                        </div>
						<lable>Jenis Kelamin</lable>
						<div>
						<?php
							if($tampil['jekel']=='L'){
								$l= "checked"; $p="";
							}else if($tampil['jekel']=='P'){
								$l= ""; $p="checked";
							}else{
								$l= ""; $p="";
							}
						?>
							<div class="input-control radio" data-role="input-control">
								<label>
									<input type="radio" name="jekel" value="L" <?php echo $l ?> />
                                    <span class="check"></span>
                                    Laki-laki
                                </label>
                            </div>
                            <div class="input-control radio" data-role="input-control">
								<label>
									<input type="radio" name="jekel" value="P" <?php echo $p ?> />
                                    <span class="check"></span>
                                    Perempuan
                                </label>
                            </div>
                        </div>
						<label>Alamat</label>
                        <div class="input-control textarea" data-role="input-control">
                            <textarea name="alamat" rows="2"><?php echo $tampil['alamat']; ?></textarea>
						</div>

                        <lable>Email</lable>
                        <div class="input-control text" data-role="input-control">
                            <input type="text" name="email"
							 value="<?php echo $tampil['email_user'];?>">
							<button class="btn-clear" tabindex="-1"></button>
                        </div>
				</div>
				
			</div>
			<center>
			<input type="submit" name="Edit" value="Simpan Perubahan">
			</center>
			</form>
        </div>
    </div>
</div>
</section>
</body>
    <footer class="dark" data-load="bawahan.php"></footer>
</html>
<?php
}else{
	session_destroy();
	header('Location:formRegistrasi.php?status=Silahkan Login');
}
?>