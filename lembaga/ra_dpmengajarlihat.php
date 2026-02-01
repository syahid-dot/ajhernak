<?php
session_start();
include_once('proses/ra_dpguru.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$tmp = explode("#",$_POST['rowid']);
$lihat = $koneksi->jadwal($tmp[0], $tmp[1]);	
echo "Kelas : $tmp[2] <br> Jam : $tmp[3] <br> Mapel : $lihat[nama_mapel] <br> Guru : $lihat[nama_guru]";
}else{
	header("location:../index.php");
}	
?>
