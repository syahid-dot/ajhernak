<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/closing.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['admin']))
{
	if($_POST['status']=="jadwal"){
		$jadwal = $koneksi->jadwal($_SESSION['sekolah']);
		if(!is_null($jadwal)){
			$koneksi->jadwalproses($_SESSION['sekolah']);
		}
	}if($_POST['status']=="absensi"){
		$absen = $koneksi->absen($_SESSION['sekolah']);
		$dp = $koneksi->datangpulang($_SESSION['sekolah']);
		$kg = $koneksi->kegiatan($_SESSION['sekolah']);
		if(!is_null($absen)){
			$koneksi->absenproses($_SESSION['sekolah']);
		}
		if(!is_null($dp)){
			$koneksi->datangpulangproses($_SESSION['sekolah']);
		}
		if(!is_null($kg)){
			$koneksi->kegiatanproses($_SESSION['sekolah']);
		}
	}else{
		
	}
}
?>