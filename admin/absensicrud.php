<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/absensi.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['admin']))
{
$bln = date("F");	
	if($_POST['status']=="simpan"){
		$koneksi->simpan($_SESSION['sekolah'], $_SESSION['guru'], $_POST['rowid'], $_POST['jam'], $_SESSION['mapel'], $_SESSION['kelas'], $_POST['ck'], $_SESSION['tanggal'], $_SESSION['idsms'], $bln, $_SESSION['idtapel'], $_SESSION['ket'], $_SESSION['alasan']);		
		$murid = $koneksi->jummurid($_SESSION['kelas']);
		$absen = $koneksi->jumabsen($_SESSION['kelas'], $_SESSION['mapel'], $_SESSION['tanggal']);
		$murid = isset($murid['jml']) ? ($murid['jml']) : '';
		$absen = isset($absen['jum']) ? ($absen['jum']) : '';
		if($murid==$absen){
			echo "1";
		}else{
			echo "tidak";
		}
	}
	else if($_POST['status']=="update"){
		$koneksi->update($_POST['kelas'], $_POST['mapel'], $_POST['tanggal'], $_POST['nama'], $_POST['jam'], $_POST['ck']);					
		$_SESSION['notif'] = "Data Berhasil di Ubah";
	}
	else if($_POST['status']=="lihathapus"){
		$koneksi->lihathapus($_POST['kelas'], $_POST['mapel'], $_POST['tanggal'], $_POST['nama']);					
		$_SESSION['notif'] = "Data Berhasil di Hapus";
	}
	else{
		$koneksi->hapus($_POST['kelas'], $_POST['mapel'], $_POST['tanggal']);					
		$_SESSION['notif'] = "Data Berhasil di Hapus";
	}
}
?>