<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/ra_mingguan.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
	$koneksi->simpan($_SESSION['idlem'], $_POST['bj'], $_POST['bh']);					
	$_SESSION['pesan'] = "Data Berhasil di Atur";	
}
?>