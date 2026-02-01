<?php 
session_start();
include_once('proses/spp.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$murid = $koneksi->murid($_POST['kls']);
?>
<select class="form-control" name="murid" id="murid" required>
	<option value="">Pilih Murid</option>
<?php
	foreach($murid as $mrd){
?>
	<option value="<?php echo "$mrd[id_murid]-$mrd[nama_murid]"; ?>"><?php echo "$mrd[nis]#$mrd[nama_murid]"; ?></option>
<?php
	}
?>
</select>
<script type="text/javascript">
$("#murid").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Murid"
});
$("#murid").change(function(){
	$("#animasimrd").show();
	var mrd = $("#murid").val();
	// Menggunakan ajax untuk mengirim dan dan menerima data dari server
	$.ajax({
		url : "spp_getnominal.php",
		method : "POST",
		data : {"mrd":mrd},
		success: function(data){
			$('#nominal').html(data);
		}
	});
	$.ajax({
		url : "spp_getbulan.php",
		method : "POST",
		data : {"mrd":mrd},
		success: function(data){
			$("#animasimrd").hide();
			$('#bulan').html(data);
		}
	});
});
</script>
<?php
}
?>
