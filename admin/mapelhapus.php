<?php
session_start();
include_once('proses/mapel.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['admin']))
{
$tmp = explode("#",$_POST['id']);
$jadwal = $koneksi->jadwal($tmp[0]);
$absen = $koneksi->absen($tmp[0]);
$jd = isset($jadwal['id_jadwal']) ? $jadwal['id_jadwal'] : '';
$ab = isset($absen['id_absen_mapel']) ? $absen['id_absen_mapel'] : '';
	if($jd!=""){
		echo "
		Data Mapel</br>
		Mapel : $tmp[1]</br>
		<p style='color:red;'>Tidak Bisa Di Hapus, Karena Jadwal Sedang Berjalan...!</br>1. Biarkan Sampai Proses Semester Selesai</br>2. Ganti atau Ubah di Data Jadwal<p>

		  <div class='modal-footer'>
			<button type='button' class='btn btn-primary pull-right' data-dismiss='modal'>Tutup</button>
		  </div>";
	}else if($ab!=""){
		echo "
		Data Mapel</br>
		Mapel : $tmp[1]</br>
		<p style='color:red;'>Tidak Bisa Di Hapus, Karena Dalam Proses Absensi Sedang Berjalan...!</br>1. Biarkan Sampai Proses Semester Selesai</br><p>

		  <div class='modal-footer'>
			<button type='button' class='btn btn-primary pull-right' data-dismiss='modal'>Tutup</button>
		  </div>";
	}
	else{
		echo "
		<p style='color:orange;'>Yakin Anda Mau menghapus Data Mapel..?</p>
		Mapel : $tmp[1]</br>		
		";
		?>
		<input type="hidden" class="form-control" id="id" value="<?php echo "$tmp[0]"; ?>">
		<div class="modal-footer">
			<span id="animasiz" style="display:none;"><img src="animasi.gif" width="50px"/></span>
			<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
			<button type="submit" id="konfirmasi" class="btn btn-danger">Hapus</button>
		</div>
<script type="text/javascript">
$('#konfirmasi').click(function() {	
	var id = $("#id").val();		
	$("#konfirmasi").prop("disabled",true);
	$("#animasiz").show();
	$.ajax({	
	  url: "mapelcrud.php",
	  type: "POST",
	  data: {
		  "id": id,			 
		  "status": "hapus"		 
	  },
	  success:function(data){			
			window.location.href = "mapel.php";			 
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
