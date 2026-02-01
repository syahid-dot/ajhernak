<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/jadwal.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
	if($_POST['status']=="simpan"){
		$koneksi->simpan($_POST['hari'], $_POST['kelas'], $_POST['jurusan'], $_POST['user'], $_POST['lembaga'], $_POST['jam'], $_POST['mapel'], $_POST['guru'], $_SESSION['idsms'], $_SESSION['idtapel']);					
		$_SESSION['notif'] = "Data Berhasil di Input";
	}else if($_POST['status']=="update"){
		$koneksi->update($_POST['id'], $_POST['user'], $_POST['guru'], $_POST['mapel']);					
		$_SESSION['notif'] = "Data Berhasil di Ubah";
		echo $_SESSION['notif'];
	}else if($_POST['status']=="simpanlagi"){
		$koneksi->tambahsimpan($_POST['hari'], $_POST['kelas'], $_POST['jurusan'], $_POST['user'], $_SESSION['idlem'], $_POST['jam'], $_POST['mapel'], $_POST['guru'], $_SESSION['idsms'], $_SESSION['idtapel']);				
		$_SESSION['notif'] = "Data Berhasil di Input";
		echo $_SESSION['notif'];
	}else{
		$koneksi->hapus($_POST['id']);					
		$_SESSION['notif'] = "Data Berhasil di Hapus";
	}
}
?>