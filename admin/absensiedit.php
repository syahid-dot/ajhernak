<?php
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/absensi.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['admin']))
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
	echo "Jam Ke $row[jamke]";
?>	<input type="hidden" class="jam" value="<?php echo "$row[jamke]"; ?>">
	<select class="ck">
		<option value="m"<?php if($row['ck']=="m"){ echo "selected"; }?>>m</option>
		<option value="s"<?php if($row['ck']=="s"){ echo "selected"; }?>>s</option>
		<option value="i"<?php if($row['ck']=="i"){ echo "selected"; }?>>i</option>
		<option value="a"<?php if($row['ck']=="a"){ echo "selected"; }?>>a</option>
	</select>
<?php
}
?>
  <div class="modal-footer">
	<span id="animasiz" style="display:none;"><img src="animasi.gif" width="50px"/></span>
	<button type="button" id="tutup" class="btn btn-warning" data-dismiss="modal">Tutup</button>
	<button type="submit" id="ubah" class="btn btn-primary">Ubah</button>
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
			url : "absensicrud.php",
			method : "POST",
			data : {
				"kelas" : kls,
				"mapel" : mpl,
				"tanggal" : tgl,
				"nama" : nama,
				"jam" : jam,
				"ck" : ck,
				"status" : "update"
			},
			success: function(data){
				window.location = "absensilihat.php?tgl="+tgl+"&mpl="+mpl+"&kls="+kls;
			}
		})
	})
})
</script>  
<?php
}else{
	header("location:../index.php");
}
?>