<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/abs_dpguru.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$tgl = date("Y-m-d");
$bln = date("F");
	if($_POST['status']=="dguru"){
		$koneksi->simpandguru($_SESSION['idlem'], $_SESSION['idguru'], $tgl, $bln, $_POST['datang'], $_SESSION['idsms'], $_SESSION['idtapel']);
		$_SESSION['pesan'] = "Data Berhasil di Input";
	}
	else if($_POST['status']=="pguru"){
		$koneksi->simpanpguru($_SESSION['idguru'], $tgl, $_POST['pulang']);
		$_SESSION['pesan'] = "Data Berhasil di Input";
	}else{
		$koneksi->update($_POST['kelas'], $_POST['mapel'], $_POST['tanggal'], $_POST['nama'], $_POST['jam'], $_POST['ck']);				
		$_SESSION['pesan'] = "Data Berhasil di Ubah";
	}
}
?>