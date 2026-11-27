<?php
// Program ini akan Dijalankan ketika Tombol BELI diklik, tombol BELI ada di halaman Produk Barang

// Baca Kode Pelanggan yang Login
session_start();

if(isset($_SESSION['username'])){
	include "config/koneksi.php";
	$username=$_SESSION['username'];

	if(isset($_GET['id_barang'])) {
	// Baca Kode Barang yang dipilih
	$id_barang = $_GET['id_barang'];
	
	// Baca data di dalam Keranjang Belanja	
	$cekSql = "SELECT * FROM tmp_keranjang WHERE id_barang='$id_barang' AND username='$username'";
	$cekQry = mysqli_query($kon, $cekSql)or die ("Gagal ambil data barang".mysqli_error());
	if(mysqli_num_rows($cekQry) >=1) {
		// Jika barang sudah pernah dipilih, maka update saja jumlah barangnya (+1)
		$mySql = "UPDATE tmp_keranjang SET jumlah=jumlah + 1 WHERE id_barang='$id_barang' AND username='$username'";

	}
	else {
		// Jika barang belum pernah dipilih, maka tambahkan baris baru ke keranjang
		$mySql = "SELECT * FROM setup_barang WHERE id_barang='$id_barang'";
		$myQry = mysqli_query($kon,$mySql) or die ("Gagal ambil data barang".mysqli_error());
		$myData = mysqli_fetch_array($myQry);
		
		// Membaca data dari tabel Barang, untuk diinput ke tabel TMP
		$hargaModal	= $myData['hargabarang']-(($myData['diskon'])/100)*$myData['hargabarang'];
		$tanggal	= date('Y-m-d');
		
		// Simpan data ke TMP (Keranjang Belanja)
		$mySql	= "INSERT INTO tmp_keranjang (id_barang, harga, jumlah, tanggal, username) 
					VALUES('$id_barang', '$hargaModal', '100', '$tanggal','$username')";
	}
	
	// Menjalankan SQL di atas ( Update jumlah barang & Input barang baru ke TMP)
	$myQry = mysqli_query($kon,$mySql) or die ("Error".mysql_error());
	if ($myQry) {
		echo "<meta http-equiv='refresh' content='0; url=keranjang_belanja.php'>";
	}
}


}
else{
	session_destroy();
	header('Location:formRegistrasi.php?status=Silahkan Login');
}
?>
