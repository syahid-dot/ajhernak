<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/absensi.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$hr = date("w");
$hr = $hr+1;
$kls = $_POST['kls'];
$mapel = $koneksi->mapel($_SESSION['idguru'], $kls, $hr);
?>
<select id="mapel">
	<option value="">Pilih Mata Pelajaran</option>
	<?php						
	foreach($mapel as $row){
	?>
		<option value="<?php echo "$row[id_mapel]"; ?>"><?php echo "$row[nama_mapel]"; ?></option>
	<?php
	}
	?>
</select>
<script>
$(document).ready(function() {
	$("#mapel").change(function(){
	var kls = $("#kelas").val();
	var mpl = $("#mapel").val();
	if(kls.length==""){
		$("#notif").show();
		$("tbody").remove();
	}else if(mpl.length==""){
		$("#notif").show();
		$("tbody").remove();
	}else{
	$("#animasix").show();
		$.ajax({
			url : "absensidata.php",
			method : "POST",
			data : 'kls='+kls+'&mpl='+mpl,
			success: function(data){
				$("#animasix").hide();
				$('.bungkustbl').html(data);
			}
		})
	}
	}); 
})
</script>
<?php
}else{
	header("location:../index.php");
}
?>