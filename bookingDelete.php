<?php session_start();

if(isset($_SESSION['username'])){
	include "config/koneksi.php";
	$username=$_SESSION['username'];
		
		mysqli_query($kon,"DELETE FROM tbl_bukti WHERE id_pesan =".$_GET['id']); 
		mysqli_query($kon,"DELETE FROM tbl_pesan WHERE id_pesan =".$_GET['id']); 
	
	header ("location:bookingList.php");
}
?>