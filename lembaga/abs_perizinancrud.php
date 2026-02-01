<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/abs_perizinan.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
	if($_POST['status']=="simpan"){
		$koneksi->simpan($_SESSION['idlem'], $_SESSION['idguru'], $_SESSION['idsms'], $_SESSION['idtapel'], $_POST['kelas'], $_POST['murid'], $_POST['statusx'], $_POST['keterangan'], $_POST['dari'], $_POST['sampai']);
	}else{
		$koneksi->hapus($_POST['id']);
	}
}
?>