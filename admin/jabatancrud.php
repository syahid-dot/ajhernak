<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/jabatan.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['admin']))
{
	if($_POST['status']=="simpanguru"){
		$koneksi->simpanguru($_POST['nama'], $_POST['jabatan']);
		$_SESSION['notif'] = "Data Berhasil di Input";
	}
	else if($_POST['status']=="simpanjbt"){
		$koneksi->simpanjbt($_SESSION['sekolah'], $_POST['nama']);
		$_SESSION['notif'] = "Data Berhasil di Input";
	}
	else if($_POST['status']=="updateguru"){
		$koneksi->updateguru($_POST['id'], $_POST['nama'], $_POST['jabatan']);
		$_SESSION['notif'] = "Data Berhasil di Ubah";
	}
	else if($_POST['status']=="updatejbt"){
		$koneksi->updatejbt($_POST['id'], $_POST['nama']);
		$_SESSION['notif'] = "Data Berhasil di Ubah";
	}
	else if($_POST['status']=="hapusguru"){
		$koneksi->hapusguru($_POST['id']);					
		$_SESSION['notif'] = "Data Berhasil di Hapus";
	}
	else{
		$koneksi->hapusjbt($_POST['id']);					
		$_SESSION['notif'] = "Data Berhasil di Hapus";
	}
}
?>