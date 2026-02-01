<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/abs_kegiatan.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$tgl = date("Y-m-d");
$bln = date("F");
	if($_POST['status']=="simpan"){
		$koneksi->simpan($_SESSION['idlem'], $_SESSION['idguru'], $_POST['kegiatan'], $_POST['kelas'], $_POST['rowid'], $tgl, $_POST['ket'], $bln, $_SESSION['idsms'], $_SESSION['idtapel']);
		$_SESSION['skelas'] = $_POST['kelas'];
		$_SESSION['skegiatan'] = $_POST['kegiatan'];
		$murid = $koneksi->jummurid($_POST['kegiatan'], $_POST['kelas']);
		$absen = $koneksi->jumabsen($_POST['kegiatan'], $_POST['kelas'], $tgl);
		$murid = isset($murid['jml']) ? ($murid['jml']) : '';
		$absen = isset($absen['jum']) ? ($absen['jum']) : '';
		if($murid==$absen){
			echo "1";
		}else{
			echo "tidak";
		}
	}else if($_POST['status']=="update"){
		$koneksi->update($_POST['id'], $_POST['ck']);				
		$_SESSION['pesan'] = "Data Berhasil di Ubah";
	}else{
		//$koneksi->hapus($_POST['id']);					
		$_SESSION['pesan'] = "Data Berhasil di Hapus";
	}
}
?>