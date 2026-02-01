<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/kelas.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['admin']))
{
	if($_POST['status']=="simpan"){
		$koneksi->simpan($_SESSION['sekolah'], $_POST['jurusan'], $_POST['jenjang'], $_POST['kelas']);					
		$_SESSION['notif'] = "Data Berhasil di Input";
	}else if($_POST['status']=="update"){
		$koneksi->update($_POST['id'], $_POST['jurusan'], $_POST['jenjang'], $_POST['kelas']);					
		$_SESSION['notif'] = "Data Berhasil di Ubah";
	}else if($_POST['status']=="naik"){
		for($i=0; $i<count($_POST['murid']); $i++){
		    $koneksi->naik($_POST['lama'], $_POST['baru'], $_POST['murid'][$i]);
		}
		$_SESSION['notif'] = "Data Berhasil di Ubah";
	}else{
		$koneksi->hapus($_POST['id']);					
		$_SESSION['notif'] = "Data Berhasil di Hapus";
	}
}
?>