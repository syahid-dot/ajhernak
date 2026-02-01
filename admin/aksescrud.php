<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/akses.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['admin']))
{
	if($_POST['status']=="simpan"){	
		$koneksi->simpan($_POST['nama'], @$_POST['kelas'], $_POST['guru'], $_POST['menu']);					
		$_SESSION['notif'] = "Data Berhasil di Input";
		//header("location:akses.php");
	}
	else if($_POST['status']=="menu"){			
		$koneksi->simpanmenu($_SESSION['sekolah'], $_POST['nama'], $_POST['menu']);					
		$_SESSION['notif'] = "Data Berhasil di Input";
	}else if($_POST['status']=="delmenu"){			
		$koneksi->deletemenu($_SESSION['sekolah'], $_POST['nama'], $_POST['menu']);					
		$_SESSION['notif'] = "Data Berhasil di Input";
	}
	else if($_POST['status']=="submenu"){			
		$koneksi->simpansub($_SESSION['sekolah'], $_POST['nama'], $_POST['sub']);					
		$_SESSION['notif'] = "Data Berhasil di Input";
	}else if($_POST['status']=="delsub"){			
		$koneksi->deletesub($_SESSION['sekolah'], $_POST['nama'], $_POST['menu']);					
		$_SESSION['notif'] = "Data Berhasil di Input";
	}
	else{
		
	}
}
?>