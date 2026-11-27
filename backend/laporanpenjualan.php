<?php error_reporting(0);
?>
<?php session_start();

if(isset($_SESSION['user_admin'])){
  include "../config/koneksi.php";
  $username =$_SESSION['user_admin'];
  $level    =$_SESSION['level'];
    
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="css/plugins/dataTables/dataTables.bootstrap.css" rel="stylesheet">
    <link href="css/sb-admin.css" rel="stylesheet">

</head>

<body>
    <div id="wrapper">

        <?php
      if($level=='admin' or $level=='manager'){
        include"nav.php";
      }else{
        echo "Anda tidak punya hak access!";
      }
    ?>

        <div id="page-wrapper">
            <div class="row col-lg-12">
      <br>          
                <div class="panel panel-default">
                    <div class="panel-heading"><h3>Laporan Penjualan</h3></div>
                    <div class="panel-body">   
                        <form action="lap_penjualan_tgl.php" target="_blank" method="post" enctype="multipart/form-data">
                        <fieldset>
                          <div class="row" style="text-align: center;">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>Dari</label>
                                    <input class="form-control" name="tgl1" type="date" required>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>Sampai</label>
                                    <input class="form-control" name="tgl2" type="date" required>
                                </div>
                                
                            </div>
                            </div>
                            <input type="submit" value="cari" name="cari" class="btn btn-info">
                                </p></center>
                            </fieldset>
                        </form>
                    </div>
                  </div>    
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