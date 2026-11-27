<?php error_reporting(0);
?>
<?php session_start();

if(isset($_SESSION['user_admin'])){
	include "../config/koneksi.php";
    include("date_helper.php");
	$username	=$_SESSION['user_admin'];
	$level		=$_SESSION['level'];

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="css/plugins/dataTables/dataTables.bootstrap.css" rel="stylesheet">
    <link href="css/sb-admin.css" rel="stylesheet">

</head>

<body>
    <div id="wrapper">

       	<?php
			if($level=='manager'){
				include"nav.php";
			}else{
				echo "Anda tidak punya hak access!";
			}
		?>


        <div id="page-wrapper">
            <div class="row col-lg-12">
      <br>          
             
                    <div class="panel-body">
                        <div class="row col-lg-13">
                        	<div class="table-responsive">
                        	<table class="table table-hover table-striped" id="dataTables-transaksi">
                                <thead>
                                    <tr>
                                        <th class="text-center">ID Barang</th>
                                        <th class="text-center">Nama Barang</th>
                                        <th class="text-center">Satuan</th>
                                        <th class="text-center">Harga Barang</th>
                                        <th class="text-center">Tersedia</th>
                                        <th class="text-center">Diskon</th>
                                        <th class="text-center">Harga Jual</th>
                                        <th class="text-center">Keterangan</th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                <?php
                                    $comot=mysqli_query($kon,"SELECT * FROM setup_barang");
                                    while($isi_tbl=mysqli_fetch_array($comot))
                                    {
                                    $timestamp = date('d-F-Y');

                                ?>
                                    <tr>
                                        <td><?php echo $isi_tbl['id_barang'] ?></td>
                                        <td width="100px"><?php echo $isi_tbl['namabarang']; ?></td>
                                        <td><?php echo $isi_tbl['satuan']; ?></td>
                                        <td><?php echo $isi_tbl['hargabarang']; ?> IDR</td>
                                        <td><?php echo $isi_tbl['sisa']; ?> Dus</td>
                                        <td><?php echo $isi_tbl['diskon']; ?> %</td>
                                        <td><?php echo $isi_tbl['hargabarang']-(($isi_tbl['diskon'])/100)*$isi_tbl['hargabarang'];?> IDR</td>
                                        <td><?php echo $isi_tbl['keterangan']; ?></td>
                                    </tr>
                                <?php
                                    }
                                ?>
                                </tbody>
                                
                            </table>
                            </div>
                        </div>
					</div>
                    <div class="panel-footer">Manager</div>

                    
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