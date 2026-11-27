<?php session_start();

if(isset($_SESSION['user_admin'])){
	include "../config/koneksi.php";
    include"date_helper.php";
	$username	=$_SESSION['user_admin'];
	$level		=$_SESSION['level'];
		
	if(isset($_POST['Edit'])){
		mysqli_query($kon,"UPDATE tbl_pesan SET status='$_POST[status]' WHERE id_pesan = '$_POST[id]'");
	}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penjualan</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="css/plugins/dataTables/dataTables.bootstrap.css" rel="stylesheet">
    <link href="css/sb-admin.css" rel="stylesheet">

</head>

<body>
    <div id="wrapper">

       	<?php
			if($level=='admin'){
				include"nav.php";
            }
            elseif($level=='gudang'){
                include"nav.php";
			}else{
				echo "Anda tidak punya hak access!";
			}
		?>

        <div id="page-wrapper">
            <div class="row col-lg-12">
      <br>          
      <div class="panel panel-default">
            <div class="panel-heading"><h3>Data Penjualan</h3></div>
                    <div class="panel-body">
                        <div class="row col-lg-13">
                        	<div class="table-responsive">
                        	<table class="table table-hover table-striped" id="dataTables-transaksi">
                                <thead>
                                    <tr>
                                        <th class="text-center">ID</th>
                                        <th class="text-center">SJ</th>
                                        <th class="text-center">Tgl Pesan</th>
                                        <th class="text-center">Nama Barang</th>
                                        <th class="text-center">Harga</th>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-center">Total Harga</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                <?php
                                    $comot=mysqli_query($kon,"SELECT * FROM transaksi_detail, setup_barang, tbl_pesan WHERE
														transaksi_detail.id_barang=setup_barang.id_barang AND transaksi_detail.id_pesan=tbl_pesan.id_pesan AND status='S2' ");
                                    while($isi_tbl=mysqli_fetch_array($comot))
                                    {
                                    $timestamp = date('d-F-Y');
                                ?>
                                    <tr>
                                        <td>YSA00<?php echo $isi_tbl['id_pesan'] ?></td>
                                        <td>SJ00<?php echo $isi_tbl['id_pesan'] ?></td>
                                        <td><?php echo indonesian_date($isi_tbl['tgl_pesan']); ?></td>
                                        <td><?php echo $isi_tbl['namabarang']; ?></td>
                                        <td><?php echo $isi_tbl['harga']; ?> IDR</td>
                                        <td><?php echo $isi_tbl['jumlah']; ?> Dus</td>
                                        <td><?php echo $isi_tbl['harga'] * $isi_tbl['jumlah'] ?> IDR</td>
                                        <td>
                                            <div class="tooltip-demo">
    											<?php
                                            	if($isi_tbl['status']=='S1'){
    												$stat="Menunggu";
    											}else if($isi_tbl['status']=='S2'){
    												$stat="Lunas";
    											}else if($isi_tbl['status']=='S3'){
    												$stat="Bayar diTempat";
    											}else if($isi_tbl['status']=='S4'){
    												$stat="Telah Tour";
    											}else{
    												$stat="";
    											}
    											echo $stat;
    											?>                                 
                                                </span>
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
                    <div class="panel-footer">Admin

                    
                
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