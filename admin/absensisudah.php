<?php 
date_default_timezone_set("Asia/Jakarta");
include_once('proses/absensi.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['admin']))
{
$dataedit = $koneksi->datasudah($_SESSION['mapel'], $_SESSION['kelas'], $_SESSION['tanggal']);
echo "<h4>Absensi Sudah Dilakukan</h4>
Mapel : $dataedit[nama_mapel]</br>
Kelas : $dataedit[nama_kelas]</br>
Tanggal : $dataedit[tgl_absen_mapel]
";
}else{
	header("location:../index.php");
}
?>