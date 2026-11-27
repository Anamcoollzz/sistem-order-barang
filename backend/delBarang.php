<?php session_start();

if(isset($_SESSION['user_admin'])){
	include "../config/koneksi.php";
	$username=$_SESSION['user_admin'];
	
		mysqli_query($kon,"DELETE FROM tbl_pesan WHERE id_barang =".$_GET['id']); 
		mysqli_query($kon,"DELETE FROM setup_barang WHERE id_barang =".$_GET['id']);

	
	header ("location:setupBarang.php");
}
?>