<?php
session_start();

if(isset($_SESSION['username'])){
	include "config/koneksi.php";
    ob_start();
    include(dirname(__FILE__).'/bookingFinish.php');
    $content = ob_get_clean();

}else{
	session_destroy();
	header('Location:formRegistrasi.php?status=Silahkan Login');
}
?>