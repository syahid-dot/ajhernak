<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/guru.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['admin']))
{
	if($_POST['status']=="simpan"){
		$n=60;
		$url = $koneksi->url($n);
		$koneksi->simpan($_SESSION['sekolah'], $_POST['kode'], $_POST['nama'], $_POST['jk'], $_POST['tempat'], $_POST['tanggal'], $_POST['alamat'], $_POST['ijazah'], $_POST['kampus'], $_POST['user'], $_POST['pass'], $url);
		$_SESSION['notif'] = "Data Berhasil di Input";
	}
	else if($_POST['status']=="update"){
		$koneksi->update($_POST['id'], $_POST['kode'], $_POST['nama'], $_POST['jk'], $_POST['tempat'], $_POST['tanggal'], $_POST['alamat'], $_POST['ijazah'], $_POST['kampus'], $_POST['user'], $_POST['pass']);					
	}
	else if($_POST['status']=="excel"){
		$koneksi->getImage('excel','file');
		if($koneksi->getImage_validateExtension()){
			if($koneksi->getImage_validateSize()){
				echo "error";
			}else{
				echo "success";
			}
		}else{
			echo "error";
		}	
	}
	else if($_POST['status']=="import"){
		$koneksi->getImage('excel','file');
		$dire=$koneksi->file_dir;
		$koneksi->import($dire, $_SESSION['sekolah']);
		$_SESSION['notif'] = "Data Berhasil di Input";
	}
	else{
		$koneksi->hapus($_POST['id']);					
		$_SESSION['notif'] = "Data Berhasil di Hapus";
	}
}
?>