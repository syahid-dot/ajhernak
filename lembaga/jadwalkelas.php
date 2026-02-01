<?php
session_start();
include_once('proses/jadwal.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
?>
<select class="form-control" id="kelas">
	<option value="">Pilih Kelas</option>					
<?php
	$kelas = $koneksi->jadwalkelas($_SESSION['idlem'], $_POST['hari']);
	foreach($kelas as $kls){
		echo "<option value='$kls[id_kelas]#$kls[id_jurusan]'>$kls[nama_kelas]</option>";
	}
?>
</select>
</script>
<?php
}else{
	header("location:../index.php");
}	
?>
