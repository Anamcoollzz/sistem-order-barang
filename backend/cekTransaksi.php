<?php error_reporting(0);
?>
<?php session_start();

if(isset($_SESSION['user_admin'])){
	include "../config/koneksi.php";
    include("date_helper.php");
	$username	=$_SESSION['user_admin'];
	$level		=$_SESSION['level'];
		
	if(isset($_POST['Edit']))

    if ($_POST['sisa']<=$_POST['jumlahbeli']) {
			echo " <script>
			alert('Maaf Stok Barang tidak mencukupi, Silahkan memberitau bagian gudang untuk tambah stok');window.location.href='cekTransaksi.php';</script>";

		} 

        else {

        $editSql = "UPDATE tbl_pesan SET status='S2' WHERE id_pesan='$_POST[id]'";
        $editQry = mysqli_query($kon,$editSql) or die ("Eror Query Edit".mysqli_error());
        if($editQry){
            # Pindahkan data dari pemesanan Item (belum dibayar) ke Penjualan Item (sudah dibayar)
            $itemSql = "SELECT * FROM transaksi_detail WHERE id_pesan='$_POST[id]'";
            $itemQry = mysqli_query($kon,$itemSql) or die ("Gagal query ambil data".mysqli_error());
            while ($itemRow = mysqli_fetch_array($itemQry)) {
                $jumlahBrg  = $itemRow['jumlah'];
                $kodeBrg    = $itemRow['id_barang'];
                
                # Update stok
                $mySql = "UPDATE setup_barang SET sisa=sisa- $jumlahBrg WHERE id_barang='$kodeBrg'";
                mysqli_query($kon,$mySql) or die ("Gagal query update stok".mysqli_error());
            }
            
            // Refresh
            echo "<meta http-equiv='refresh' content='0; url=cekTransaksi.php'>";
        }
    
        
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
                    <div class="panel-heading"><h3>Cek Transaksi</h3></div>
                    <div class="panel-body">   

                        <form name="cekTransaksi" action="cekTransaksi.php" method="post" enctype="multipart/form-data">
                        <?php
                            if (isset($_GET['id']))
                            {
                            $comot_id=mysqli_query($kon,"select * from transaksi_detail inner join setup_barang on transaksi_detail.id_barang=setup_barang.id_barang where id_pesan='$_GET[id]'");
                            $ngisi=mysqli_fetch_array($comot_id);
                            }                       
                        ?>
                        <fieldset>
                        	<div class="row">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>ID Pesan</label>
                                    <input class="form-control" name="id" type="text" value="<?php echo $ngisi['id_pesan']; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>ID Barang</label>
                                    <input class="form-control" name="id_barang" type="text" value="<?php echo $ngisi['id_barang']; ?>" readonly>
                                </div>
                                
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select class="form-control" name="status">
                                        <?php
                                        for($i=1; $i<=2; $i++){
                                            if($i==1){
                                                $value="S1";
                                                $salue="Menunggu";
                                            }else if($i==2){
                                                $value="S2";
                                                $salue="Diproses";
                                            }
                                            
                                            if($ngisi['status']==$value){
                                                $sel= "selected";
                                            }else{
                                                $sel= "";
                                            }
                                            echo "<option value='$value' $sel>$salue</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                       		</div>

                            <div class="col-lg-4" hidden="">
                                <div class="form-group" hidden="">
                                    <label>Jumlah Beli</label>
                                    <input class="form-control" name="jumlahbeli" type="text" value="<?php echo $ngisi['jumlah']; ?>" readonly>
                                </div>
                                
                            </div>
                            <div class="col-lg-4" hidden="">
                                <div class="form-group" hidden="">
                                    <label>Sisa</label>
                                    <input class="form-control" name="sisa" type="text" value="<?php echo $ngisi['sisa']; ?>" readonly>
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
                                        <th class="text-center">ID</th>
                                        <th class="text-center">Tgl Pesan</th>
                                        <th class="text-center">Nama Pelanggan</th>
                                        <th class="text-center">No Telp</th>
                                        <th class="text-center">Alamat Kirim</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                <?php
                                    $comot=mysqli_query($kon,"SELECT * FROM tbl_pesan, tbl_user WHERE
														tbl_pesan.id_user=tbl_user.id_user  AND status='S1'");
                                    while($isi_tbl=mysqli_fetch_array($comot))
                                    {
                                    $timestamp = date('d-F-Y');

                                ?>
                                    <tr>
                                        <td>YSA00<?php echo $isi_tbl['id_pesan'] ?></td>
                                        <td><?php echo indonesian_date($isi_tbl['tgl_pesan']); ?></td>
                                        <td><?php echo $isi_tbl['nama_user']; ?></td>
                                        <td><?php echo $isi_tbl['nohp']; ?></td>
                                        
                                        <td width="100px"><?php echo $isi_tbl['alamatkirim']; ?></td>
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
                                        <td>
										<div class="tooltip-demo">
                                        	<a href="cekTransaksi.php?id=<?php echo $isi_tbl[0]; ?>"><button type="button" class="btn btn-xs btn-primary" data-toggle="tooltip" data-placement="top" title="Edit Transaksi"><i class="fa fa-wrench"></i></button></a>
                                            <a href="delTransaksi.php?id=<?php echo $isi_tbl[0]; ?>"><button type="button" class="btn btn-xs btn-danger"data-toggle="tooltip" data-placement="top" title="Delete Transaksi" onclick="return confirm('Apa anda yakin ingin menghapus data ini ?')"><i class="fa fa-trash-o"></i></button></a>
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