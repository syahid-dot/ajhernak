<?php
session_start();
include_once('proses/kegiatanpes.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$data = $koneksi->datahapus($_POST['kegiatan'], $_POST['kelas']);
	echo "
	<p style='color:orange;'>Yakin Anda Mau menghapus Data Mapel..?</p>
	Data Kegiatan</br>
	kegiatan : $data[nama_kegiatan]</br>
	Kelas : $data[nama_kelas]</br>	
	";
	?>
	<input type="hidden" class="form-control" id="kegiatany" value="<?php echo "$_POST[kegiatan]"; ?>">
	<input type="hidden" class="form-control" id="kelasy" value="<?php echo "$_POST[kelas]"; ?>">
	<div class="modal-footer">
		<span id="animasiz" style="display:none;"><img src="animasi.gif" width="50px"/></span>
		<button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
		<button type="submit" class="btn btn-primary" id="konfirmasi">Hapus</button>
	</div>
<script type="text/javascript">
$("#konfirmasi").click(function() {
var kgt = $("#kegiatany").val();
var kls = $("#kelasy").val();
	$("#konfirmasi").prop("disabled",true);
	$("#animasiz").show();
	$.ajax({
		url : "kegiatanpescrud.php",
		method : "POST",
		data : {"kegiatan":kgt, "kelas":kls, "status":"hapus"},
		success: function(data){
			window.location = "kegiatanpes.php";
		}
	})
})
</script>
<?php
}else{
	header("location:../index.php");
}
?>
