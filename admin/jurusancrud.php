<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/jurusan.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['admin']))
{
	if($_POST['status']=="simpan"){
		$koneksi->simpan($_SESSION['sekolah'], $_POST['nama']);					
		$_SESSION['notif'] = "Data Berhasil di Input";
	}else if($_POST['status']=="edit"){
		$koneksi->edit($_POST['id'], $_POST['nama']);					
		$_SESSION['notif'] = "Data Berhasil di Ubah";
	}else{
		$koneksi->hapus($_POST['id']);					
		$_SESSION['notif'] = "Data Berhasil di Hapus";
	}
}
?>