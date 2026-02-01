<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/jam.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
	if($_POST['status']=="simpan"){
		$koneksi->simpan($_POST['lembaga'], $_POST['guru'], $_POST['nama'], $_POST['hari'], $_POST['jamnya'], $_POST['jamnya1']);					
		$_SESSION['notif'] = "Data Berhasil di Input";
	}else if($_POST['status']=="update"){
		$koneksi->update($_POST['idnya'], $_POST['guru'], $_POST['nama'], $_POST['awal'], $_POST['akhir']);					
		$_SESSION['notif'] = "Data Berhasil di Ubah";
		echo $_SESSION['notif'];
	}else{
		$koneksi->hapus($_POST['id']);					
		$_SESSION['notif'] = "Data Berhasil di Hapus";
	}
}
?>