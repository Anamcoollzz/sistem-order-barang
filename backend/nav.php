<?php
error_reporting(E_ALL ^ E_NOTICE); 
session_start();
	include "../config/koneksi.php";
	$username=$_SESSION['user_admin'];
    $level=$_SESSION['level'];
	
	$comot_admin=mysqli_query($kon,"select nama from tbl_admin where user_admin='$username'");   
	$ngisi_admin=mysqli_fetch_array($comot_admin);
?>

<?php
    if ($username=='admin'){?>

<nav class="navbar navbar-default navbar-fixed-top" role="navigation" style="margin-bottom: 0">
    <div class="navbar-header">
        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".sidebar-collapse">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>
        <a class="navbar-brand" href="home.php">Admin Page</a>
    </div>
    <ul class="nav navbar-top-links navbar-right">
        <li class="dropdown">
            <a class="dropdown-toggle" data-toggle="dropdown" href="#"><?php echo $ngisi_admin['nama']; ?>
                <i class="fa fa-user fa-fw"></i>  <i class="fa fa-caret-down"></i>
            </a>
            <ul class="dropdown-menu dropdown-messages">
                <li class="divider"></li>
                <li><a href="logout.php"><i class="fa fa-sign-out fa-fw"></i> Logout</a>
                </li>
            </ul>

        </li>
    </ul>
    <div class="navbar-default navbar-static-side" role="navigation">
        <div class="sidebar-collapse">
            <ul class="nav" id="side-menu">
                <li><a href="home.php"><i class="fa fa-dashboard fa-fw"></i> Dashboard</a></li>
                <li class="dropdown-header">Menu Customer</li>
                <li><a href="customer.php"><i class="fa fa-book fa-fw"></i> Data Customer </a>
                <li class="dropdown-header">Menu Pemesanan&Penjualan</li>
                <li><a href="cekTransaksi.php"><i class="fa fa-book fa-fw"></i> Pemesanan </a>
                <li><a href="cekPenjualan.php"><i class="fa fa-book fa-fw"></i> Penjualan </a>    
                <li class="dropdown-header">Menu Setup</li>
                <li><a href="setupContact.php"><i class="fa fa-phone-square fa-fw"></i> Setup Contact</a>
                <li class="dropdown-header">Menu Laporan</li>
                <li><a href="laporanpenjualan.php"><i class="fa fa-phone-square fa-fw"></i> Laporan Penjualan</a>
            </ul>
        </div>
    </div>
</nav>
<?php
}
?>

<?php
    if ($username=='gudang'){?>

<nav class="navbar navbar-default navbar-fixed-top" role="navigation" style="margin-bottom: 0">
    <div class="navbar-header">
        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".sidebar-collapse">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>
        <a class="navbar-brand" href="home.php">Gudang Page</a>
    </div>
    <ul class="nav navbar-top-links navbar-right">
        <li class="dropdown">
            <a class="dropdown-toggle" data-toggle="dropdown" href="#"><?php echo $ngisi_admin['nama']; ?>
                <i class="fa fa-user fa-fw"></i>  <i class="fa fa-caret-down"></i>
            </a>
            <ul class="dropdown-menu dropdown-messages">
                <li class="divider"></li>
                <li><a href="logout.php"><i class="fa fa-sign-out fa-fw"></i> Logout</a>
                </li>
            </ul>

        </li>
    </ul>
    <div class="navbar-default navbar-static-side" role="navigation">
        <div class="sidebar-collapse">
            <ul class="nav" id="side-menu">
                <li><a href="home.php"><i class="fa fa-dashboard fa-fw"></i> Dashboard</a></li>    
                <li class="dropdown-header">Menu Setup</li>
                <li><a href="setupBarang.php"><i class="fa fa-book fa-fw"></i> Setup Barang</a>
                <li class="dropdown-header">Menu Update Stok</li>
                <li><a href="updateStok.php"><i class="fa fa-book fa-fw"></i> Update Stok Barang</a>
                <li class="dropdown-header">Menu Laporan</li>
                <li><a href="laporandataproduk.php" target="_blank"><i class="fa fa-book fa-fw"></i>Laporan Data Produk</a>
            </ul>
        </div>
    </div>
</nav>
<?php
}
?>

<?php
    if ($username=='manager'){?>

<nav class="navbar navbar-default navbar-fixed-top" role="navigation" style="margin-bottom: 0">
    <div class="navbar-header">
        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".sidebar-collapse">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>
        <a class="navbar-brand" href="home.php">Manager Page</a>
    </div>
    <ul class="nav navbar-top-links navbar-right">
        <li class="dropdown">
            <a class="dropdown-toggle" data-toggle="dropdown" href="#"><?php echo $ngisi_admin['nama']; ?>
                <i class="fa fa-user fa-fw"></i>  <i class="fa fa-caret-down"></i>
            </a>
            <ul class="dropdown-menu dropdown-messages">
                <li class="divider"></li>
                <li><a href="logout.php"><i class="fa fa-sign-out fa-fw"></i> Logout</a>
                </li>
            </ul>

        </li>
    </ul>
    <div class="navbar-default navbar-static-side" role="navigation">
        <div class="sidebar-collapse">
            <ul class="nav" id="side-menu">
                <li><a href="home.php"><i class="fa fa-dashboard fa-fw"></i> Dashboard</a></li>    
                <li class="dropdown-header">Menu Barang</li>
                <li><a href="lihatbarang.php"><i class="fa fa-book fa-fw"></i> Lihat Barang</a>
                <li class="dropdown-header">Menu Laporan</li>
                <li><a href="laporanpenjualan.php"><i class="fa fa-book fa-fw"></i>Laporan Data Penjualan</a>
            </ul>
        </div>
    </div>
</nav>
<?php
}
?>