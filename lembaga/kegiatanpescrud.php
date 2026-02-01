<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/kegiatanpes.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
	if($_POST['status']=="simpan"){
		$cek = $koneksi->cek($_SESSION['idlem'], $_POST['kegiatan'], $_POST['kelas']);		
		if(is_null($cek)){			
			$koneksi->simpan($_SESSION['idlem'], $_POST['kegiatan'], $_POST['kelas'], $_POST['murid']);
			$_SESSION['pesan'] = "Data Berhasil di Input";			
		}else{
			$_SESSION['pesan'] = "Data Sudah Ada";
		}
	}
	else if($_POST['status']=="hapuslihat"){
		$koneksi->hapuslihat($_POST['id']);					
		$_SESSION['pesan'] = "Data Berhasil di Hapus";
	}
	else if($_POST['status']=="lihatsimpan"){				
		$koneksi->lihatsimpan($_SESSION['idlem'], $_POST['kegiatan'], $_POST['kelas'], $_POST['murid']);
		$_SESSION['pesan'] = "Data Berhasil di Input";		
	}
	else{
		$koneksi->hapus($_POST['kegiatan'], $_POST['kelas']);					
		$_SESSION['pesan'] = "Data Berhasil di Hapus";
	}
}
?>