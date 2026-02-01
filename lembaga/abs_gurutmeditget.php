<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/abs_gurutm.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$dataedit = $koneksi->dataedit($_POST['rowid']);
echo "Nama : $dataedit[nama_murid]</br>
Mapel : $dataedit[nama_mapel]</br>
Kelas : $dataedit[nama_kelas]</br>
Tanggal : $dataedit[tgl_absen_mapel]
";
?>
	<input type="hidden" id="nama" value="<?php echo "$dataedit[id_siswa]"; ?>">
	<input type="hidden" id="kelasx" value="<?php echo "$dataedit[id_kelas]"; ?>">
	<input type="hidden" id="mapelx" value="<?php echo "$dataedit[id_mapel]"; ?>">
	<input type="hidden" id="tglx" value="<?php echo "$dataedit[tgl_absen_mapel]"; ?>"></br>
	<p>Silahkan Ubah Keterangan Di Bawah Ini</p>
<?php
$ck = $koneksi->dataeditck($dataedit['id_siswa'], $dataedit['id_mapel'], $dataedit['id_kelas'], $dataedit['tgl_absen_mapel']);
foreach($ck as $row){
	$jm = $row['nama_jam'];
	$jm = substr($jm,7,3);
	echo "Jam Ke $jm";
?>	<input type="hidden" class="jam" value="<?php echo "$row[jamke]"; ?>">
	<select class="ck">
		<option value="m"<?php if($row['ck']=="m"){ echo "selected"; }?>>m</option>
		<option value="s"<?php if($row['ck']=="s"){ echo "selected"; }?>>s</option>
		<option value="i"<?php if($row['ck']=="i"){ echo "selected"; }?>>i</option>
		<option value="i"<?php if($row['ck']=="d"){ echo "selected"; }?>>d</option>
		<option value="a"<?php if($row['ck']=="a"){ echo "selected"; }?>>a</option>
	</select>
<?php
}
?>
  <div class="modal-footer">
	<span id="animasiz" style="display:none;"><img src="animasi.gif" width="50px"/></span>
	<button type="button" id="tutup" class="btn btn-warning" data-dismiss="modal">Tutup</button>
	<button type="submit" id="ubah" class="btn btn-primary">Simpan</button>
  </div>
<script>
$(document).ready(function(){	 
	$('#ubah').click(function(){
	$("#animasiz").show();
	var nama = $("#nama").val();
	var kls = $("#kelasx").val();
	var mpl = $("#mapelx").val();
	var tgl = $("#tglx").val();
	var jam = [];
	var ck = [];
	$(".jam").each(function(){
      jam.push(this.value);
    });
	$(".ck").each(function(){
      ck.push(this.value);
    });
		$.ajax({
			url : "abs_gurutmcrud.php",
			method : "POST",
			data : {
				"kelas" : kls,
				"mapel" : mpl,
				"tanggal" : tgl,
				"nama" : nama,
				"jam" : jam,
				"ck" : ck,
			},
			success: function(){
				$.ajax({
					url : "abs_gurutmedit2.php",
					method : "POST",
					data : {
						"kls" : kls,
						"mpl" : mpl,
						"tgl" : tgl,
					},
					success: function(data){
						$("#animasiz").hide();						
						$("#editku").modal("hide");
						$('.bungkustbl').html(data);
						$("#pesan").show();
						$("#pesan").fadeOut(3000);
					}
				});	
			}
		});	
	});
});
</script>  
<?php
}else{
	header("location:../index.php");
}
?>