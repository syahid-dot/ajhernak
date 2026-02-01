<?php
session_start();
include_once('proses/jadwal.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$edit = $koneksi->edit($_POST['rowid']);	
?>
<table class="table table-responsive">
	<tr>
		<td>Hari</td>
		<td>Kelas</td>
		<td>Jam Ke</td>
		<td>Guru</td>
		<td>Mapel</td>
	</tr>
	<tr>
		<td><?php echo "$edit[nama_hari]"; ?></td>
		<td><?php echo "$edit[nama_kelas]"; ?></td>
		<td><?php echo "$edit[nama_jam]"; ?></td>
		<td><?php echo "$edit[nama_guru]"; ?></td>
		<td><?php echo "$edit[nama_mapel]"; ?></td>
	</tr>
</table>
<?php
}else{
	header("location:../index.php");
}	
?>
