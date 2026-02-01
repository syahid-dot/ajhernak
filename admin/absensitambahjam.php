<?php
session_start();
include_once('proses/absensi.php');
$user = new database();
if(isset($_SESSION['admin']))
{
	$jam = $user->jam($_POST['hari'], $_POST['mapel'], $_POST['kelas']);
	$ada = $user->ada($_POST['kelas'], $_POST['mapel'], $_POST['tanggal']);
	$adax = isset($ada['id_guru']) ? ($ada['id_guru']) : '';
	$stt = isset($ada['status']) ? ($ada['status']) : '';
	if (is_array($jam) || is_object($jam))
	{
	$_SESSION['tanggal'] = $_POST['tanggal'];
	$_SESSION['hari'] = $_POST['hari'];
	$_SESSION['mapel'] = $_POST['mapel'];
	$_SESSION['kelas'] = $_POST['kelas'];	
	?>
		<div class="mb-3 row">
			<div class="col-sm-4">
			<?php
			foreach($jam as $jm){
				$_SESSION['guru'] = $jm['id_guru'];
				$guru = $jm['nama_guru'];
				echo "$jm[nama_jam],";
			}
			echo "Guru : $guru";
			?>				
			</div>								
			<div class="col-sm-2">
				<select class="form-control" id="ket" <?php if($adax!=""){ echo "disabled"; } ?>>
					<option value="">Keterangan</option>		
					<option value="m" <?php if($stt=='m'){ echo "selected"; }?>>M</option>		
					<option value="s" <?php if($stt=='s'){ echo "selected"; }?>>S</option>		
					<option value="i" <?php if($stt=='i'){ echo "selected"; }?>>I</option>		
					<option value="a" <?php if($stt=='a'){ echo "selected"; }?>>A</option>		
				</select>
				<span id="notifkt" style="color:red;display:none;">Keterangan Belum DI Pilih</span>
			</div>
			<div class="col-sm-4">
				<input type="text" class="form-control" name="alasan" id="alasan" placeholder="Alasan Tidak Masuk" <?php if($stt!=""){ echo "disabled"; }?>>
			</div>
			<div class="col-sm-2">
				<input type="submit" class="btn btn-primary" id="lanjut" value="Lanjut">
			</div>
		</div>
<script type="text/javascript">
$("#lanjut").click(function(){	
	var ket = $("#ket").val();
	var alasan = $("#alasan").val();
if(ket.length==""){
    $("#notifkt").show();
    $("#notifkt").fadeOut(3000);
}else{
	$("#animasi").show();
	$("#hmk").remove();
	$.ajax({
		url : "absensidata.php",
		method : "POST",
		data : {
			"ket":ket,
			"alasan":alasan,
		},
		success: function(data){
			$("#animasi").hide();			
			$("#datamurid").html(data);
			$("#ket").prop("disabled",true);
			$("#alasan").prop("disabled",true);
		}
	});
}
})
</script>		
<?php
	}else{
		echo "Tidak Ada Jadwal";
	}
}else{
	header("location:index.php");
}
?>