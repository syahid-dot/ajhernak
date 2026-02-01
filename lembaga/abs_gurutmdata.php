<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/abs_gurutm.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
	$kelas = $_POST['kls'];
	$mapel = $_POST['mpl'];
	$_SESSION['tm'] = $_POST['ket'];
	$_SESSION['alasan'] = $_POST['alasan'];
	$_SESSION['gurutm'] = $_POST['guru'];
	$semester = $_SESSION['idsms'];
	$tapel = $_SESSION['idtapel'];
	$tgl = date("Y-m-d");
	
	$murid = $koneksi->jummurid($kelas);
	$absen = $koneksi->jumabsen($kelas, $mapel, $tgl);	

	if($murid['jml']==$absen['jum']){
		include "abs_gurutmedit.php";
	}else{	
		include "abs_gurutmmurid.php";
	}
}else{
	header("location:../index.php");
}
?>
