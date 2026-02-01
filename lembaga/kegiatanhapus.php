<?php
session_start();
include_once('proses/kegiatan.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$tmp = explode("#",$_POST['id']);
$peserta = $koneksi->peserta($tmp[0]);
$absen = $koneksi->absen($tmp[0]);
$ps = isset($peserta['id_kp']) ? $peserta['id_kp'] : '';
$ab = isset($absen['id_absen']) ? $absen['id_absen'] : '';
	if($ps!=""){
		echo "
		Data Kegiatan</br>
		kegiatan : $tmp[1]</br>
		<p style='color:red;'>Tidak Bisa Di Hapus, Karena Proses Peserta Sedang Berjalan...!</br>1. Biarkan Sampai Proses Semester Selesai<p>

		  <div class='modal-footer'>
			<button type='button' class='btn btn-primary pull-right' data-dismiss='modal'>Tutup</button>
		  </div>";
	}else if($ab!=""){
		echo "
		Data Kegiatan</br>
		kegiatan : $tmp[1]</br>
		<p style='color:red;'>Tidak Bisa Di Hapus, Karena Dalam Proses Absensi Sedang Berjalan...!</br>1. Biarkan Sampai Proses Semester Selesai<p>

		  <div class='modal-footer'>
			<button type='button' class='btn btn-primary pull-right' data-dismiss='modal'>Tutup</button>
		  </div>";
	}
	else{
		echo "
		<p style='color:orange;'>Yakin Anda Mau menghapus Data Mapel..?</p>
		Kegiatan : $tmp[1]</br>		
		";
		?>
		<input type="hidden" class="form-control" id="id" value="<?php echo "$tmp[0]"; ?>">
		<div class="modal-footer">
			<span id="animasiz" style="display:none;"><img src="animasi.gif" width="50px"/></span>
			<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
			<button type="submit" id="konfirmasi" class="btn btn-primary">Hapus</button>
		</div>
<script type="text/javascript">
$('#konfirmasi').click(function() {	
	var id = $("#id").val();		
	$("#konfirmasi").prop("disabled",true);
	$("#animasiz").show();
	$.ajax({	
	  url: "kegiatancrud.php",
	  type: "POST",
	  data: {
		  "id": id,			 
		  "status": "hapus"		 
	  },
	  success:function(data){			
			window.location.href = "kegiatan.php";			 
		 },
	});
});
</script>
<?php
	}
}else{
	header("location:../index.php");
}
?>
