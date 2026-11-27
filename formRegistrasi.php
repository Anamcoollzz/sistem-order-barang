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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>

    <script src="js/jquery/jquery.min.js"></script>
    <script src="js/jquery/jquery.widget.min.js"></script>
    <script src="js/jquery/jquery.mousewheel.js"></script>
    
    <script src="js/load-metro.js"></script>
    <script src="js/docs.js"></script>
   
<title>Login/Sign Up</title>
</head>
<?php  session_start();
include "config/koneksi.php";

if (isset($_POST['Login'])){
	$username=$_POST['username'];
	$password=$_POST['password'];
	
		$query=mysqli_query($kon, "select * from tbl_user where username='$username' and password='$password'");
		$cek=mysqli_num_rows($query);
		$row=mysqli_fetch_array($query);
		
		if($cek){
			$_SESSION['username']=$username;
			$_SESSION['password']=$password;
			
			?><script language="javascript">document.location.href="profil.php";</script><?php
			
		}else{
			?><script language="javascript">document.location.href="formRegistrasi.php?status=Gagal Login";</script><?php
		}		
		

}else{
	unset($_POST['Login']);
}

if (isset($_POST['Register'])){
	$username = $_POST['username'];
	$password = $_POST['password'];
	
    $cek_username=mysqli_num_rows(mysqli_query
                 ($kon,"SELECT username FROM tbl_user
                   WHERE username='$_POST[username]'"));
    // Kalau username sudah ada yang pakai
    
    // Kalau username valid, inputkan data ke tabel users
    if(empty($_POST['tgl_lahir'])){
        echo "<script>alert('Data Tanggal Lahir Tidak Boleh Kosong')</script>";
    }
    if ($cek_username > 0){
        echo "<script>alert('Username sudah ada yang pakai.')</script>";
    }

    else{
		$query = mysqli_query($kon,"insert into tbl_user (nama_user, email_user, username, password, jekel, tgl_lahir,alamat)
		value ('$_POST[nama]','$_POST[email]','$_POST[username]','$_POST[password]','$_POST[jekel]','$_POST[tgl_lahir]','$_POST[alamat]')");
	
		if($query){
			header("location:formRegistrasi.php?status=Anda Berhasil Register");
		
		}else{
				?><script language="javascript">document.location.href="formRegistrasi.php?status=Gagal Register";</script><?php
		}		
	}

}

?>

<body class="metro">
    <header class="bg-darkCobalt" data-load="atasan.php"></header>
            <section class="about-banner relative">
                <div class="overlay overlay-bg"></div>
                <div class="container">             
                    <div class="row d-flex align-items-center justify-content-center">
                        <div class="about-content col-lg-12">
                            <h1 class="text-white">
                                Log In Atau Sign Up         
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
                                <h1 class="mb-10"><b><font color="black">Log In Atau Sign Up</font></b></h1>
                                <p>Form ini digunakan untuk melakukan login ke website untuk bisa melakukan pembelian/pemesanan dan jika belum mempunyai akun silahkan untuk registrasi terlebih dahulu</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
    <div class="container">
        <div class="grid">
        	<div class="accordion" data-role="accordion" data-closeany="true">
                <div class="accordion-frame">
                    <a class="active heading bg-darkCobalt fg-white" href="#">Log in</a>
                    <div class="content">
                        <div class="grid">
                            <center>
                            <div class="row col-lg-3">                
                                <center>
                                    <form name="formLogin" method="post" action="formRegistrasi.php">
                                        <fieldset>
                                        	<h5><?php  if(isset($_GET['status'])){ echo "&laquo; ".$_GET['status']." &raquo;"; }?></h5>
                                            <legend>Silahkan login</legend>
                                            <div class="input-control text" data-role="input-control">
                                                <input id="form-input" type="text" name="username" required="required" maxlength="10" placeholder="Username:" autofocus="">
                                                <script type="text/javascript">
                                                    $("#form-input").on({
                                                 keydown: function(e) {
                                                   if (e.which === 32)
                                                     return false;
                                                  },
                                                  keyup: function(){
                                                   this.value = this.value.toLowerCase();
                                                  },
                                                  change: function() {
                                                    this.value = this.value.replace(/\s/g, "");
                                                    
                                                  }
                                                });
                                                </script>
                                                <button class="btn-clear" tabindex="-1"></button>
                                            </div>
                                            <div class="input-control password" data-role="input-control">
                                                <input id="password" type="password" name="password" maxlength="12" required="required" placeholder="Password:">
                                                <script type="text/javascript">
                                                    $("#password").on({
                                                 keydown: function(e) {
                                                   if (e.which === 32)
                                                     return false;
                                                  },
                                                  keyup: function(){
                                                   this.value = this.value.toLowerCase();
                                                  },
                                                  change: function() {
                                                    this.value = this.value.replace(/\s/g, "");
                                                    
                                                  }
                                                });
                                                </script>

                                                <button class="btn-reveal" tabindex="-1"></button>
                                            </div>
                                            
                                            <input type="submit" name="Login" id="Login" value="Sign in">
                                            <input type="reset" value="Cancel">
                                        </fieldset>
                                    </form>
                                </center>
                                
                            </div>
                            </center>
							<br/>
							<div class="balloon top">
								<div class="padding5">
									Anda belum punya Akun? Klick <strong>Sign Up</strong> dibawah!
								</div>
							</div>
                        </div>
                    </div>
                </div>
                
                <div class="accordion-frame">
                    <a class="heading bg-darkRed fg-white" href="#">Sign Up</a>
                    <div class="content">
                        <div class="grid">
                            <center>
                            <div class="row col-lg-5">
                                <center>
                                    <form name="formRegister" method="post" action="formRegistrasi.php">
                                        <fieldset>
                                        	<h5><?php  if(isset($_GET['status'])){ echo "&laquo; ".$_GET['status']." &raquo;"; }?></h5>

                                            <?php if(isset($_GET["failed"])) {?>
                                            <div class="alert alert-danger alert-dismissible" role="alert">
                                              Data <strong>Tanggal Lahir</strong> tidak boleh kosong.
                                            </div>
                                        <?php } ?>

                                            <legend>Silahkan regirter di form berikut!</legend>
                                            <lable>Nama Lengkap</lable>
                                            <div class="input-control text" data-role="input-control">
                                                <input type="text" name="nama" placeholder="Masukan nama lengkap anda" required>
                                                <button class="btn-clear" tabindex="-1"></button>
                                            </div>
                                            <lable>Email</lable>
                                            <div class="input-control text" data-role="input-control">
                                                <input id="email" type="email" name="email" required placeholder="Masukan email anda">
                                                <script type="text/javascript">
                                                    $("#email").on({
                                                 keydown: function(e) {
                                                   if (e.which === 32)
                                                     return false;
                                                  },
                                                  keyup: function(){
                                                   this.value = this.value.toLowerCase();
                                                  },
                                                  change: function() {
                                                    this.value = this.value.replace(/\s/g, "");
                                                    
                                                  }
                                                });
                                                </script>
                                                <button class="btn-clear" tabindex="-1"></button>
                                            </div>
                                            <lable>Username</lable>
                                            <div class="input-control text" data-role="input-control">
                                                <input id="usernamereg" maxlength="10" type="text" name="username" placeholder="Masukan username yang anda inginkan" required>
                                                <script type="text/javascript">
                                                    $("#usernamereg").on({
                                                 keydown: function(e) {
                                                   if (e.which === 32)
                                                     return false;
                                                  },
                                                  keyup: function(){
                                                   this.value = this.value.toLowerCase();
                                                  },
                                                  change: function() {
                                                    this.value = this.value.replace(/\s/g, "");
                                                    
                                                  }
                                                });
                                                </script>

                                                <button class="btn-clear" tabindex="-1"></button>
                                            </div>
                                            <lable>Password</lable>
                                            <div class="input-control password" data-role="input-control">
                                                <input id="passwordreg" type="password" name="password" maxlength="12" required placeholder="Masukan password yang anda inginkan" autofocus>
                                                <script type="text/javascript">
                                                    $("#passwordreg").on({
                                                 keydown: function(e) {
                                                   if (e.which === 32)
                                                     return false;
                                                  },
                                                  keyup: function(){
                                                   this.value = this.value.toLowerCase();
                                                  },
                                                  change: function() {
                                                    this.value = this.value.replace(/\s/g, "");
                                                    
                                                  }
                                                });
                                                </script>
                                                <button class="btn-reveal" tabindex="-1"></button>
                                            </div>
                                            <lable>Jenis Kelamin</lable>
                                            <div>
                                                <div class="input-control radio" data-role="input-control">
                                                    <label>
                                                        <input type="radio" name="jekel" value="L" required />
                                                        <span class="check"></span>
                                                        Laki-laki
                                                    </label>
                                                </div>
                                                <div class="input-control radio" data-role="input-control">
                                                    <label>
                                                        <input type="radio" name="jekel" value="P" />
                                                        <span class="check"></span>
                                                        Perempuan
                                                    </label>
                                                </div>
                                            </div>
                                            <lable>Tanggal Lahir</lable>
                                                <div class="input-control text" data-role="input-control" >
                                                    <div class="input-control text" data-role="datepicker" data-format="dd mmmm yyyy" data-effect="fade">
                                                        <input type="text" name="tgl_lahir" required>
                                                        <span class="btn-date"></span>
                                                    </div>
                                                </div>
                                            <label>Alamat</label>
                                                <div class="input-control textarea" data-role="input-control">
                                                    <textarea id="alamat" name="alamat" rows="2" placeholder="Masukan alamat lengkap anda" required></textarea>
                                                    <script type="text/javascript">
                                                    $("#alamat").prop('required',true);
                                                    </script>
                                                </div>

                                            <input type="submit" name="Register" value="Sign Up">
                                            <input type="reset" value="Cancel">
                                        </fieldset>
                                    </form>
                                </center>
                                
                            </div>
                            </center>
                        </div>
                    </div>
                </div>
        	</div>
        </div>
    </div>
    <footer class="dark" data-load="bawahan.php"></footer>
</body>
</html>
