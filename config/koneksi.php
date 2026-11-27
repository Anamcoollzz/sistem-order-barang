<?php
	$host	= "127.0.0.1";
	$user	= "root";
	$pass	= "root";
	$db		= "db_ta";
	
	$kon = mysqli_connect($host, $user, $pass);
	$kondb = mysqli_select_db($kon, $db);

	date_default_timezone_set('Asia/Jakarta');
	$time=time();
	
?>