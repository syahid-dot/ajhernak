<?php 
session_start();
include_once('proses/aturtapel.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['admin']))
{
$tapel = $koneksi->tapel($_POST['id']);
?>
<label class="col-sm-2 col-form-label">Tapel</label>
<div class="col-sm-10">
	<select class="form-control" id="tapel">
		<option value="">Pilih Tapel</option>
	<?php
	foreach($tapel as $row){
		echo "<option value='$row[id_tapel]'>$row[nama_tapel]</option>";
	}
	?>						
	</select>
</div>
<?php
}
?>
