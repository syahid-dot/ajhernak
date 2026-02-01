<?php
session_start();
include_once('proses/jadwal.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
?>
<select class="form-control" id="jamxy">
	<option value="">Pilih Jam</option>					
<?php
	$jam = $koneksi->tambahjam($_POST['kelas'], $_POST['hari']);
	foreach($jam as $jm){
		echo "<option value='$jm[id_jam]'>$jm[nama_jam]</option>";
	}
?>
</select>
<script type="text/javascript">
$("#jamxy").change(function() {
	var jam = $("#jamxy").val();
	if(jam.length==""){
		$("#simpanlagi").prop("disabled",true);
	}else{
		$("#simpanlagi").prop("disabled",false);
	}
});
</script>
<?php
}else{
	header("location:../index.php");
}	
?>
