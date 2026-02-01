<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/abs_kegiatan.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$kgt = $_POST['kgt'];
$kelas = $koneksi->kelas($kgt);
?>
<select id="kelas">
	<option value="">Pilih Kelas</option>
	<?php						
	foreach($kelas as $row){
	?>
		<option value="<?php echo "$row[id_kelas]"; ?>"><?php echo "$row[nama_kelas]"; ?></option>
	<?php
	}
	?>
</select>
<script>
$(document).ready(function() {
	$("#kelas").change(function(){
	var kls = $("#kelas").val();
	var kgt = $("#kegiatan").val();
	if(kls.length==""){
		$("#notif").show();
		$("tbody").remove();
	}else if(kgt.length==""){
		$("#notif").show();
		$("tbody").remove();
	}else{
	$("#animasix").show();
		$.ajax({
			url : "abs_kegiatandata.php",
			method : "POST",
			data : 'kls='+kls+'&kgt='+kgt,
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