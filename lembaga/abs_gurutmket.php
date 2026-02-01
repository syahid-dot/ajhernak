<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/abs_gurutm.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$tgl = date("Y-m-d");
$hr = date("w");
$hr = $hr+1;
$_SESSION['klsedit'] = $_POST['kls'];
$_SESSION['mpledit'] = $_POST['mpl'];
$kls = $_SESSION['klsedit'];
$mpl = $_SESSION['mpledit'];
$ada = $koneksi->ada($kls, $mpl, $tgl);
$jam = $koneksi->jam($kls, $mpl, $hr);
$guru = $koneksi->guru($kls, $mpl, $hr);
if (is_array($jam) || is_object($jam))
	{
		foreach($jam as $jm){
			echo "$jm[nama_jam],";
		}
		echo "Guru : $guru[nama_guru]<input type='hidden' name='guru' id='guru' value='$guru[id_guru]'></br>";
$adax = isset($ada['id_guru']) ? ($ada['id_guru']) : '';
$stt = isset($ada['status']) ? ($ada['status']) : '';
?>
	<select id="ket" <?php if($adax!=""){ echo "disabled"; } ?>>
		<option value="">Keterangan</option>		
		<option value="m" <?php if($stt=='m'){ echo "selected"; }?>>M</option>
		<option value="s" <?php if($stt=='s'){ echo "selected"; }?>>S</option>
		<option value="i" <?php if($stt=='i'){ echo "selected"; }?>>I</option>
		<option value="i" <?php if($stt=='d'){ echo "selected"; }?>>D</option>
		<option value="a" <?php if($stt=='a'){ echo "selected"; }?>>A</option>
	</select>
	<input type="text" name="alasan" id="alasan" placeholder="Alasan Tidak Masuk" <?php if($stt!=""){ echo "disabled"; }?>>
	<button type="button" name="proses" id="proses" class="btn btn-sm btn-success">Proses</button></br>
	<span id="notifx" style="display:none;">Keterangan Tidak Boleh Kosong</span>
<script>
$(document).ready(function() {
	$("#proses").click(function(){
	var kls = $("#kelas").val();
	var mpl = $("#mapel").val();
	var guru = $("#guru").val();
	var ket = $("#ket").val();
	var als = $("#alasan").val();
	if(ket.length==""){
		$("#notifx").show();
		$("#notifx").fadeOut(2000);
		$("tbody").remove();
	}else{
	$("#animasix").show();
	$("#pilih").remove();
		$.ajax({
			url : "abs_gurutmdata.php",
			method : "POST",
			data : 'kls='+kls+'&mpl='+mpl+'&ket='+ket+'&guru='+guru+'&alasan='+als,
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
		echo "Tidak Ada Jadwal Hari Ini";
	}
}else{
	header("location:../index.php");
}
?>