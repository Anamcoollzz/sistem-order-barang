<?php session_start();

if(isset($_SESSION['username'])){
	include "config/koneksi.php";
	$username=$_SESSION['username'];
		
		mysqli_query($kon,"DELETE FROM tmp_keranjang WHERE id =".$_GET['id']);  
	
	header ("location:keranjang_belanja.php");
}
?>