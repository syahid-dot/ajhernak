<?php 
session_start();
include_once('proses/closing.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['admin']))
{
	if($_POST['status']=='jadwal'){
        echo "$_SESSION[tapel] $_SESSION[sms]";
	}else if($_POST['status']=='absensi'){
        echo "$_SESSION[tapel] $_SESSION[sms]";
	}
	else{
		echo "gg";
	}
}
?>
