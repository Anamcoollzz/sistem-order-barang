<?php session_start();

if(isset($_SESSION['user_admin'])){
	include "../config/koneksi.php";
    include "date_helper.php";
	$username	=$_SESSION['user_admin'];
	$level		=$_SESSION['level'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="css/plugins/dataTables/dataTables.bootstrap.css" rel="stylesheet">
    <link href="css/sb-admin.css" rel="stylesheet">
    <style type="text/css"></style>

</head>
<body>
    <div id="wrapper">	
        <?php
            if ($username=='admin'){
                include"nav.php";
        ?>


         <div id="page-wrapper">
            <div class="row col-lg-12">
                <h1 class="page-header">Dashboard <?php echo $level; ?></h1>
            </div>
            
            <div class="row">
            <div class="col-lg-8">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-bar-chart-o fa-fw"></i> Transaksi Terkini
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th class="text-left">#</th>
                                    <th class="text-left">ID Pesan</th>
                                    <th class="text-left">Tgl Pesan</th>
                                    <th class="text-left">Jam</th>
                                    <th class="text-left">Nama Pelanggan</th>
                                    <th class="text-left">Status</th>
                                </tr>
                            </thead>
                            
                            <tbody>
                            <?php
                            $no=1;
                                $comot=mysqli_query($kon,"SELECT * FROM tbl_pesan, tbl_user WHERE tbl_pesan.id_user=tbl_user.id_user  ORDER BY tgl_pesan DESC, waktu1 DESC");
                                while($isi_tbl=mysqli_fetch_array($comot))
                                {
                                $total_harga    =$isi_tbl['harga_tour']*$isi_tbl['jumlah'];
                                $timestamp = date('d-F-Y');   
                            ?>

                                <tr>
                                    <td><?php echo $no++ ?></td>
                                    <td>YSA00<?php echo $isi_tbl['id_pesan'] ?></td>
                                    <td><?php echo indonesian_date($isi_tbl['tgl_pesan']); ?></td>
                                    <td><?php echo $isi_tbl['waktu1']; ?></td>
                                    <td><?php echo $isi_tbl['nama_user']; ?></td>
                                    <td><div class="tooltip-demo"><span data-toggle="tooltip" data-placement="top" 
                                        title="Total Harga <?php echo $total_harga; ?> IDR">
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
                                        ?></span></div>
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
            <!------------------------------------------------------------------------------------------------>
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-bar-chart-o fa-fw"></i> Bukti Pembayaran yang Ter-Upload Terkini
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped" >
                            <thead>
                                <tr>
                                    <th class="text-left">#</th>
                                    <th class="text-left">ID Pesan</th>
                                    <th class="text-left">Tanggal Upload</th>
                                    <th class="text-left">Jam</th>
                                    <th class="text-left">Nama</th>
                                    <th class="text-left">File</th>
                                </tr>
                            </thead>
                            
                            <tbody>
                            <?php
                                $no=1;
                                
                                $comot_bukti=mysqli_query($kon,"SELECT * FROM tbl_bukti, tbl_pesan, tbl_user WHERE 
                                                    tbl_bukti.id_pesan  = tbl_pesan.id_pesan AND
                                                    tbl_pesan.id_user   = tbl_user.id_user ORDER BY tgl_upload DESC, waktu2 DESC");
                                while($isi_bukti=mysqli_fetch_array($comot_bukti)) {
                                    $timestamp = date('d-F-Y');
                            ?>
                                <tr>
                                    <td><?php echo $no++ ?></td>
                                    <td>YSA00<?php echo $isi_bukti['id_pesan']; ?></td>
                                    <td><?php echo indonesian_date($isi_bukti['tgl_upload']); ?></td>
                                    <td><?php echo $isi_bukti['waktu2']; ?></td>
                                    <td><?php echo $isi_bukti['nama_user']; ?></td>
                                    <td><a href="../images/<?php echo $isi_bukti['file'];?>" target="_blank">Lihat File</a></td>
                                </tr>
                            <?php
                                }
                            ?>
                            </tbody>
                            
                        </table id="dataTables-bukti">
                    </div>
                </div>
            </div>
            </div>
            </div>
        </div>
        <?php
        }
        ?>

        <?php
            if ($username=='gudang'){
                include"nav.php";

                
        ?>
        <div id="page-wrapper">
            <div class="row col-lg-12">
                <h1 class="page-header">Dashboard <?php echo $level; ?></h1>
            </div>
            
            <div class="row">
            <div class="col-lg-12">
                <div>
                    <?php 
                    $periksa=mysqli_query($kon,"select * from setup_barang where sisa <=100");
                    while($q=mysqli_fetch_array($periksa)){  
                        if($q['sisa']<=100){            
                            echo "<div style='padding:5px' align='center' class='alert alert-warning'><span class='glyphicon glyphicon-info-sign'></span> Stok yang tersisa untuk  <a style='color:red'>". $q['namabarang']."</a> sudah kurang dari 100 Dus . Silahkan untuk update stok !!</div>"; 
                        }
                    }
                    ?>
                </div>
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-bar-chart-o fa-fw"></i> Data Cetak Surat Jalan
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped" id="dataTables-transaksi">
                            <thead>
                                <tr>
                                        <th class="text-center">SJ</th>
                                        <th width="70px" class="text-center">ID Pesan</th>
                                        <th width="170px" class="text-center">Nama Pelanggan</th>
                                        <th class="text-center">No Telepon</th>
                                        <th class="text-center">Alamat Kirim</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Aksi</th>


                                </tr>
                            </thead>
                            
                            <tbody>
                            <?php
                                $comot=mysqli_query($kon,"SELECT * FROM tbl_pesan,  tbl_user WHERE tbl_pesan.id_user=tbl_user.id_user AND status='S2' ORDER BY tgl_pesan DESC");
                                while($isi_tbl=mysqli_fetch_array($comot))
                                {
                                $total_harga    =$isi_tbl['harga_tour']*$isi_tbl['jumlah'];
                                $now= date("Y-m-d");

                                
                            ?>
                                <tr>
                                    <td>SJ00<?php echo $isi_tbl['id_pesan'] ?></td>
                                        <td>YSA00<?php echo $isi_tbl['id_pesan'] ?></td>
                                        <td><?php echo $isi_tbl['nama_user']; ?></td>
                                        <td><?php echo $isi_tbl['nohp']; ?></td>
                                        <td><?php echo $isi_tbl['alamatkirim']; ?></td>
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
                                            <a  class="button" href="
                                            suratjalan.php?Kode=<?php echo $isi_tbl[0]; ?>" data-hint="<?php echo $txtS ?>" target="_blank">Cetak</a>
                                            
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
            </div>
            </div>
        </div>
        <?php
        }
        ?>
        <?php
            if ($username=='manager'){
                include"nav.php";
        ?>


         <div id="page-wrapper">
            <div class="row col-lg-12">
                <h1 class="page-header">Dashboard <?php echo $level; ?></h1>
            </div>
            
            <div class="row">
            <div class="col-lg-8">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-bar-chart-o fa-fw"></i> Transaksi Terkini
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th class="text-left">#</th>
                                    <th class="text-left">ID Pesan</th>
                                    <th class="text-left">Tgl Pesan</th>
                                    <th class="text-left">Jam</th>
                                    <th class="text-left">Nama Pelanggan</th>
                                    <th class="text-left">Status</th>
                                </tr>
                            </thead>
                            
                            <tbody>
                            <?php
                            $no=1;
                                $comot=mysqli_query($kon,"SELECT * FROM tbl_pesan, tbl_user WHERE tbl_pesan.id_user=tbl_user.id_user  ORDER BY tgl_pesan DESC, waktu1 DESC");
                                while($isi_tbl=mysqli_fetch_array($comot))
                                {
                                $total_harga    =$isi_tbl['harga_tour']*$isi_tbl['jumlah'];
                                $timestamp = date('d-F-Y');   
                            ?>

                                <tr>
                                    <td><?php echo $no++ ?></td>
                                    <td>YSA00<?php echo $isi_tbl['id_pesan'] ?></td>
                                    <td><?php echo indonesian_date($isi_tbl['tgl_pesan']); ?></td>
                                    <td><?php echo $isi_tbl['waktu1']; ?></td>
                                    <td><?php echo $isi_tbl['nama_user']; ?></td>
                                    <td><div class="tooltip-demo"><span data-toggle="tooltip" data-placement="top" 
                                        title="Total Harga <?php echo $total_harga; ?> IDR">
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
                                        ?></span></div>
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
            <!------------------------------------------------------------------------------------------------>
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-bar-chart-o fa-fw"></i> Bukti Pembayaran yang Ter-Upload Terkini
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped" >
                            <thead>
                                <tr>
                                    <th class="text-left">#</th>
                                    <th class="text-left">ID Pesan</th>
                                    <th class="text-left">Tanggal Upload</th>
                                    <th class="text-left">Jam</th>
                                    <th class="text-left">Nama</th>
                                    <th class="text-left">File</th>
                                </tr>
                            </thead>
                            
                            <tbody>
                            <?php
                                $no=1;
                                
                                $comot_bukti=mysqli_query($kon,"SELECT * FROM tbl_bukti, tbl_pesan, tbl_user WHERE 
                                                    tbl_bukti.id_pesan  = tbl_pesan.id_pesan AND
                                                    tbl_pesan.id_user   = tbl_user.id_user ORDER BY tgl_upload DESC, waktu2 DESC");
                                while($isi_bukti=mysqli_fetch_array($comot_bukti)) {
                                    $timestamp = date('d-F-Y');
                            ?>
                                <tr>
                                    <td><?php echo $no++ ?></td>
                                    <td>YSA00<?php echo $isi_bukti['id_pesan']; ?></td>
                                    <td><?php echo indonesian_date($isi_bukti['tgl_upload']); ?></td>
                                    <td><?php echo $isi_bukti['waktu2']; ?></td>
                                    <td><?php echo $isi_bukti['nama_user']; ?></td>
                                    <td><a href="../images/<?php echo $isi_bukti['file'];?>" target="_blank">Lihat File</a></td>
                                </tr>
                            <?php
                                }
                            ?>
                            </tbody>
                            
                        </table id="dataTables-bukti">
                    </div>
                </div>
            </div>
            </div>
            </div>
        </div>
        <?php
        }
        ?>     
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
        $('#dataTables-bukti').dataTable();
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

