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
  <div class="modal-footer">
	<span id="animasixy" style="display:none;"><img src="animasi.gif" width="50px"/></span>
	<button type="button" id="tutup" class="btn btn-warning" data-dismiss="modal">Tutup</button>
	<button type="submit" id="konfirmasi" class="btn btn-danger">Hapus</button>
  </div>
<script>
$(document).ready(function(){	 
	$('#konfirmasi').click(function(){
	$("#animasixy").show();
	var nama = $("#nama").val();
	var kls = $("#kelasx").val();
	var mpl = $("#mapelx").val();
	var tgl = $("#tglx").val();	
		$.ajax({
			url : "absensicrud.php",
			method : "POST",
			data : {
				"kelas" : kls,
				"mapel" : mpl,
				"tanggal" : tgl,
				"nama" : nama,			
				"status" : "lihathapus"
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