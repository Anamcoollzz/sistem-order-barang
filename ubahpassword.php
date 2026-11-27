<?php session_start();

if(isset($_SESSION['username'])){
    include "config/koneksi.php";
    $username=$_SESSION['username'];
    

    if(isset($_POST['Edit']))
        
    {
        $password = $_POST['password'];
        $passwordlama = $_POST['passwordlama'];
        $passwordbaru = $_POST['passwordbaru'];
        if ($password==$passwordlama) {
            mysqli_query($kon,"UPDATE tbl_user SET password='$_POST[passwordbaru]' WHERE id_user= '$_POST[id_user]'");
    
        header('location:profil.php');
        }
        else{
            echo "<script>alert('Password Lama Anda Salah')</script>";
        }
        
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
    <script src="js/jquery/jquery.min.js"></script>
    <script src="js/jquery/jquery.widget.min.js"></script>
    <script src="js/jquery/jquery.mousewheel.js"></script>
    <script src="js/load-metro.js"></script>
    <script src="js/docs.js"></script>
    <style>
    </style>

<title>Ubah Password</title>
</head>

<body class="metro">
    <header class="bg-darkCobalt" data-load="atasan.php"></header>
            <section class="about-banner relative">
                <div class="overlay overlay-bg"></div>
                <div class="container">             
                    <div class="row d-flex align-items-center justify-content-center">
                        <div class="about-content col-lg-12">
                            <h1 class="text-white">
                                Ubah Password          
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
                                <h1 class="mb-10"><b><font color="black">Ubah Password</font></b></h1>
                                <p>Form ini digunakan untuk mengubah passwrod anda</p>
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
    $query  =mysqli_query($kon,"SELECT * FROM tbl_user WHERE username='$username'");
    $tampil =mysqli_fetch_array($query);
?>
    <div class="container">
        <div class="grid">
            <form name="ubahpassword" method="post" action="#">
                <center>
            <div class="row col-lg-3">
                <div class="tengah">
                        <lable hidden>ID User</lable>
                        <div hidden class="input-control text" data-role="input-control" align="center">
                            <input type="text" name="id_user" readonly
                             value="<?php echo $tampil['id_user'];?>">
                        </div>
                        <lable hidden>Password</lable>
                        <div hidden class="input-control text" data-role="input-control" align="center">
                            <input type="text" name="password" id="password" readonly
                             value="<?php echo $tampil['password'];?>">
                        </div>

                        <lable>Password Lama</lable>
                        <div class="input-control text" data-role="input-control">
                            <input type="text" name="passwordlama" id="passwordlama" placeholder="Masukkan Password Lama Anda" maxlength="12" required>
                            <script type="text/javascript">
                                                    $("#passwordlama").on({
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
                        </div>

                        <lable>Password Baru</lable>
                        <div class="input-control text" data-role="input-control">
                            <input type="text" name="passwordbaru" id="passwordbaru" placeholder="Silahkan Masukkan Password Baru Anda" maxlength="12" required>
                            <script type="text/javascript">
                                                    $("#passwordbaru").on({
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
                        </div>

                </div>
            </div>
            </center>
            <center>
            <input type="submit" name="Edit" value="Ubah">
            </center>
            </form>
        </div><br>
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