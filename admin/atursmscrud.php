<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/atursms.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['admin']))
{
	if($_POST['status']=="simpan"){
		$cek = $koneksi->ceksimpan($_POST['id'], $_POST['idtapel'], $_POST['sms']);
		if(is_null($cek)){
			$koneksi->simpan($_POST['id'], $_POST['idtapel'], $_POST['sms']);
			$_SESSION['notif'] = "Data Berhasil di Input";
		}else{
			$_SESSION['notif'] = "Gagal...! Data Sudah Ada";
		}
	}else{
		$koneksi->hapus($_POST['id'], $_POST['tapel'], $_POST['sms']);					
		$_SESSION['notif'] = "Data Berhasil di Hapus";
	}
}
?>