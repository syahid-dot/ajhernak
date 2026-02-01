<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/absensi.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
	$kelas = $_POST['kls'];
	$mapel = $_POST['mpl'];
	$semester = $_SESSION['idsms'];
	$tapel = $_SESSION['idtapel'];
	$tgl = date("Y-m-d");
	
	$murid = $koneksi->jummurid($kelas);
	$absen = $koneksi->jumabsen($kelas, $mapel, $tgl);	

	if($murid['jml']==$absen['jum']){
		include "absensiedit.php";
	}else{	
		include "absensimurid.php";
	}
}else{
	header("location:../index.php");
}
?>
