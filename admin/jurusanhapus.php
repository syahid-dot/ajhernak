<?php
session_start();
include_once('proses/jurusan.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['admin']))
{
$tmp = explode("#",$_POST['id']);
$jadwal = $koneksi->jadwal($tmp[0]);
$kelas = $koneksi->kelas($tmp[0]);
$jwl = isset($jadwal['id_jadwal']) ? $jadwal['id_jadwal'] : '';
$kls = isset($kelas['id_kelas']) ? $kelas['id_kelas'] : '';
	if($jwl!=""){
		echo "
		Data Mapel</br>
		Mapel : $tmp[1]</br>
		<p style='color:red;'>Tidak Bisa Di Hapus, Karena Jadwal Sedang Berjalan...!</br>1. Biarkan Sampai Proses Semester Selesai</br>2. Ganti atau Ubah di Data Jadwal<p>

		  <div class='modal-footer'>
			<button type='button' class='btn btn-primary pull-right' data-dismiss='modal'>Tutup</button>
		  </div>";
	}else if($kls!=""){
		echo "
		Data Mapel</br>
		Mapel : $tmp[1]</br>
		<p style='color:red;'>Tidak Bisa Di Hapus, Karena Kelas Dalam Proses Absensi Sedang Berjalan...!</br>1. Biarkan Sampai Proses Semester Selesai</br><p>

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
	  url: "jurusancrud.php",
	  type: "POST",
	  data: {
		  "id": id,			 
		  "status": "hapus"		 
	  },
	  success:function(data){			
			window.location.href = "jurusan.php";			 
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
