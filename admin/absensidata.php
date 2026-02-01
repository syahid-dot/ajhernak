<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/absensi.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['admin']))
{
	$kelas = $_SESSION['kelas'];
	$mapel = $_SESSION['mapel'];
	$tgl = $_SESSION['tanggal'];
	$ket = $_POST['ket'];
	$alasan = $_POST['alasan'];
	$semester = $_SESSION['idsms'];
	$tapel = $_SESSION['idtapel'];
		
	$murid = $koneksi->jummurid($kelas);
	$absen = $koneksi->jumabsen($kelas, $mapel, $tgl);	

	if($murid['jml']==$absen['jum']){
		include "absensisudah.php";
	}else{	
		include "absensitambahmurid.php";
	}
}else{
	header("location:../index.php");
}
?>
