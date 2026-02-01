<?php
session_start();
include_once('proses/kelas.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['admin']))
{
$data = $koneksi->datahapus($_POST['id']);
$absen = $koneksi->absen($_POST['id']);
$jadwal = $koneksi->jadwal($_POST['id']);
$murid = $koneksi->murid($_POST['id']);
$abs = isset($absen['id_absen_mapel']) ? $absen['id_absen_mapel'] : '';
$jdwl = isset($jadwal['id_jadwal']) ? $jadwal['id_jadwal'] : '';
$mrd = isset($murid['id_murid']) ? $murid['id_murid'] : '';
	if($abs!=""){
		echo "
		Data Kelas</br>
		Jurusan : $data[nama_jurusan]</br>
		Jenjang : Ke $data[jenjang]</br>
		Nama_kelas : $data[nama_kelas]</br>
		<p style='color:red;'>Tidak Bisa Di Hapus, Karena Proses Absensi Sedang Berjalan...!</br>1. Biarkan Sampai Proses Semester Selesai</br><p>

		  <div class='modal-footer'>
			<button type='button' class='btn btn-primary pull-right' data-dismiss='modal'>Tutup</button>
		  </div>";
	}else if($jdwl!=""){
		echo "
		Data Kelas</br>
		Jurusan : $data[nama_jurusan]</br>
		Jenjang : Ke $data[jenjang]</br>
		Nama_kelas : $data[nama_kelas]</br>
		<p style='color:red;'>Tidak Bisa Di Hapus, Karena Proses Jadwal Sedang Berjalan...!</br>1. Biarkan Sampai Proses Semester Selesai</br><p>

		  <div class='modal-footer'>
			<button type='button' class='btn btn-primary pull-right' data-dismiss='modal'>Tutup</button>
		  </div>";
	}else if($mrd!=""){
		echo "
		Data Kelas</br>
		Jurusan : $data[nama_jurusan]</br>
		Jenjang : Ke $data[jenjang]</br>
		Nama_kelas : $data[nama_kelas]</br>
		<p style='color:red;'>Tidak Bisa Di Hapus, Karena Masih Berkaitan dengan Data Murid...!</br><p>

		  <div class='modal-footer'>
			<button type='button' class='btn btn-primary pull-right' data-dismiss='modal'>Tutup</button>
		  </div>";
	}
	else{
		echo "
		<p style='color:orange;'>Yakin Anda Mau menghapus Data Mapel..?</p>
		Jurusan : $data[nama_jurusan]</br>
		Jenjang : Ke $data[jenjang]</br>
		Nama_kelas : $data[nama_kelas]</br>
		";
		?>
		<input type="hidden" class="form-control" id="id" value="<?php echo "$_POST[id]"; ?>">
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
	  url: "kelascrud.php",
	  type: "POST",
	  data: {
		  "id": id,			 
		  "status": "hapus"		 
	  },
	  success:function(data){			
			window.location.href = "kelas.php";			 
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
