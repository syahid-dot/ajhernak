<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/abs_kegiatan.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
	$kelas = $_POST['kls'];
	$kegiatan = $_POST['kgt'];
	$semester = $_SESSION['idsms'];
	$tapel = $_SESSION['idtapel'];
	$tgl = date("Y-m-d");
	
	//$data = $koneksi->kegiatankelas($kegiatan, $kelas);
	$murid = $koneksi->jummurid($kegiatan, $kelas);
	$absen = $koneksi->jumabsen($kegiatan, $kelas, $tgl);	

	if($murid['jml']==$absen['jum']){
		include "abs_kegiatanedit.php";
	}else{	
		include "abs_kegiatanmurid.php";
	}
}else{
	header("location:../index.php");
}
?>
