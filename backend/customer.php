<?php error_reporting(0);
?>
<?php session_start();

if(isset($_SESSION['user_admin'])){
    include "../config/koneksi.php";
    $username   =$_SESSION['user_admin'];
    $level      =$_SESSION['level'];
        
    if(isset($_POST['Edit']))

    if ($_POST['status']=="S1") {
            echo " <script>
            alert('Maaf Data Status Tidak Ada Yang Dirubah, Silahkan Teliti Kembali');window.location.href='cekTransaksi.php';</script>";
            
        } 

        else {
        mysqli_query($kon,"UPDATE tbl_user SET password='$_POST[passwordbaru]' WHERE id_user = '$_POST[id]'");        
    }

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Transaksi</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="css/plugins/dataTables/dataTables.bootstrap.css" rel="stylesheet">
    <link href="css/sb-admin.css" rel="stylesheet">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>

</head>

<body>
    <div id="wrapper">

        <?php
            if($level=='admin'){
                include"nav.php";
            }else{
                echo "Anda tidak punya hak access!";
            }
        ?>

        <div id="page-wrapper">
            <div class="row col-lg-12">
      <br>          
                <div class="panel panel-default">
                    <div class="panel-heading"><h3>Data Customer</h3></div>
                    <div class="panel-body">   

                        <form name="customer" action="customer.php" method="post" enctype="multipart/form-data">
                        <?php
                            if (isset($_GET['id']))
                            {
                            $comot_id=mysqli_query($kon,"select * from tbl_user where id_user='$_GET[id]'");
                            $ngisi=mysqli_fetch_array($comot_id);
                            }                       
                        ?>
                        <fieldset>
                            <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>ID User</label>
                                    <input class="form-control" name="id" type="text" value="<?php echo $ngisi['id_user']; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>Password</label>
                                    <input class="form-control" name="password" type="text" value="<?php echo $ngisi['password']; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>Password Baru</label>
                                    <input id="passwordbaru" class="form-control" name="passwordbaru" type="text" required>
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
                                <?php
                                    if (isset($_GET['id'])){
                                ?>
                                <input name="Edit" type="submit" value="Ubah" class="btn btn-info" data-hint="Klik untuk Edit Post">
                                </div>
                                <?php
                                    }else{
                                ?>
                                <input name="Edit" type="submit" value="Ubah" class="btn" disabled>
                                </div>
                                <?php
                                    }
                                ?>

                            </fieldset>
                        </form>
                    </div>
                    
                    <div class="panel-body">
                        <div class="row col-lg-13">
                            <div class="table-responsive">
                            <table class="table table-hover table-striped" id="dataTables-transaksi">
                                <thead>
                                    <tr>
                                        <th width="70px" class="text-center">ID User</th>
                                        <th width="100px" class="text-center">Nama User</th>
                                        <th width="fit" class="text-center">Email User</th>
                                        <th width="100px" class="text-center">Username</th>
                                        <th width="100px" class="text-center">Password</th>
                                        <th width="100px" class="text-center">Tanggal Lahir</th>
                                        <th width="30px" class="text-center">JK</th>
                                        <th class="text-center">Alamat</th>
                                        <th width="50px" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                <?php
                                    $comot=mysqli_query($kon,"SELECT * FROM tbl_user");
                                    while($isi_tbl=mysqli_fetch_array($comot))
                                    {
                                    $now= date("Y-m-d");
                                ?>
                                    <tr>
                                        <td><?php echo $isi_tbl['id_user'] ?></td>
                                        <td><?php echo $isi_tbl['nama_user']; ?></td>
                                        <td width="1px"><?php echo $isi_tbl['email_user']; ?></td>
                                        <td><?php echo $isi_tbl['username']; ?></td>
                                        <td><?php echo $isi_tbl['password']; ?></td>
                                        <td><?php echo $isi_tbl['tgl_lahir']; ?></td>
                                        <td><?php echo $isi_tbl['jekel']; ?></td>
                                        <td><?php echo $isi_tbl['alamat']; ?></td>
                                        <td>
                                        <div class="tooltip-demo">
                                            <a href="customer.php?id=<?php echo $isi_tbl[0]; ?>"><button type="button" class="btn btn-xs btn-primary" data-toggle="tooltip" data-placement="top" title="Edit Transaksi"><i class="fa fa-wrench"></i></button></a>
                                            <a href="delCustomer.php?id=<?php echo $isi_tbl[0]; ?>"><button type="button" class="btn btn-xs btn-danger"data-toggle="tooltip" data-placement="top" title="Delete Transaksi" onclick="return confirm('Apa anda yakin ingin menghapus data ini ?')"><i class="fa fa-trash-o"></i></button></a>
                                        </div>
                                        </td>
                                    </tr>
                                <?php
                                    }
                                ?>
                                </tbody>
                                
                            </table>
                            </div>
                        </div>
                    </div>
                    <div class="panel-footer">Admin</div>

                    
                </div>
            </div>
            
        </div>
    </div>
    <script src="js/jquery-1.10.2.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/plugins/metisMenu/jquery.metisMenu.js"></script>
    <script src="js/plugins/dataTables/jquery.dataTables.js"></script>
    <script src="js/plugins/dataTables/dataTables.bootstrap.js"></script>
    <script src="js/sb-admin.js"></script>
    <script>
    $('.tooltip-demo').tooltip({
        selector: "[data-toggle=tooltip]",
        container: "body"
    })
    </script>
    <script>
    $(document).ready(function() {
        $('#dataTables-transaksi').dataTable();
    });
    </script>
</body>

</html>
<?php
}else{
    session_destroy();
    header('Location:index.php?status=Silahkan Login');
}
?>