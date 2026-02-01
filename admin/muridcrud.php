<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/murid.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['admin']))
{
	if($_POST['status']=="simpan"){
		$koneksi->simpan($_SESSION['sekolah'], $_POST['kelas'], $_POST['nis'], $_POST['nama'], $_POST['tempat'], $_POST['tanggal'], $_POST['jk'], $_POST['alamat'], $_POST['sekolah']);					
		$_SESSION['notif'] = "Data Berhasil di Input";
	}else if($_POST['status']=="update"){
		$koneksi->update($_POST['id'], $_POST['kelas'], $_POST['nis'], $_POST['nama'], $_POST['tempat'], $_POST['tanggal'], $_POST['jk'], $_POST['alamat'], $_POST['sekolah']);					
	}else if($_POST['status']=="excel"){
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
	}else if($_POST['status']=="import"){
		$koneksi->getImage('excel','file');
		$dire=$koneksi->file_dir;
		$koneksi->import($dire, $_POST['kelas'], $_SESSION['sekolah']);
		$_SESSION['notif'] = "Data Berhasil di Input";
	}
	else if($_POST['status']=="hapusber"){
		$tgl = date("Y-m-d");
		$koneksi->hapusber($_POST['nama'], $_POST['alasan'], $tgl);					
		$_SESSION['notif'] = "Data Berhasil di Hapus";
	}else{
		$koneksi->hapus($_POST['id']);					
		$_SESSION['notif'] = "Data Berhasil di Hapus";
	}
}
?>