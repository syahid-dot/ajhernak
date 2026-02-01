<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/abs_gurutm.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$tgl = date("Y-m-d");
$bln = date("F");
$st = $_SESSION['tm'];	
	if($_POST['status']=="simpan"){
		$koneksi->simpan($_SESSION['idlem'], $_SESSION['gurutm'], $_POST['rowid'], $_POST['jam'], $_POST['mapel'], $_POST['kelas'], $_POST['ket'], $tgl, $_SESSION['idsms'], $bln, $_SESSION['idtapel'], $st, $_SESSION['alasan']);
		$_SESSION['skelas'] = $_POST['kelas'];
		$_SESSION['smapel'] = $_POST['mapel'];
		$murid = $koneksi->jummurid($_POST['kelas']);
		$absen = $koneksi->jumabsen($_POST['kelas'], $_POST['mapel'], $tgl);
		$murid = isset($murid['jml']) ? ($murid['jml']) : '';
		$absen = isset($absen['jum']) ? ($absen['jum']) : '';
		if($murid==$absen){
			echo "1";
		}else{
			echo "tidak";
		}
	}else{
		$koneksi->update($_POST['kelas'], $_POST['mapel'], $_POST['tanggal'], $_POST['nama'], $_POST['jam'], $_POST['ck']);				
		$_SESSION['pesan'] = "Data Berhasil di Ubah";
	}
}
?>