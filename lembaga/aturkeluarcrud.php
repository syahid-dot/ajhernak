<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/aturkeluar.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
	if($_POST['status']=="simpan"){
		$koneksi->simpan($_SESSION['idlem'], $_POST['nama']);					
		$_SESSION['pesan'] = "Data Berhasil di Input";
	}else if($_POST['status']=="edit"){
		$koneksi->edit($_POST['id'], $_POST['nama']);					
		$_SESSION['pesan'] = "Data Berhasil di Ubah";
	}else{
		$koneksi->hapus($_POST['id']);					
		$_SESSION['pesan'] = "Data Berhasil di Hapus";
	}
}
?>