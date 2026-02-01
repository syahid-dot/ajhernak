<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/bayarlain.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
	if($_POST['status']=="simpan"){
	$tgl = date("Y-m-d");
	$uang = preg_replace("/[^0-9]/", "", $_POST['uang']);
		$koneksi->simpan($_SESSION['idlem'], $_SESSION['idguru'], $_SESSION['idtapel'], $_SESSION['idsms'], $_POST['bayar'], $_POST['kls'], $_POST['mrd'], $tgl, $uang, $_POST['ket']);					
		$_SESSION['pesan'] = "Data Berhasil di Input";
	}else{
		$koneksi->hapus($_POST['id']);					
		$_SESSION['pesan'] = "Data Berhasil di Hapus";
	}
}
?>