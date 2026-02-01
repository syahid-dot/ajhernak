<?php
session_start();
include_once('proses/guru.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['admin']))
{
$data = $koneksi->edit($_POST['id']);
$jabatan = $koneksi->jabatan($_POST['id']);
$absen = $koneksi->absen($_POST['id']);
$jbt = isset($jabatan['id_jabatanguru']) ? $jabatan['id_jabatanguru'] : '';
$abs = isset($absen['id_absen_mapel']) ? $absen['id_absen_mapel'] : '';
	if($jbt!=""){
		echo "
		Data Guru</br>
		Kode : $data[kode_guru]</br>
		Nama : $data[nama_guru]</br>
		<p style='color:red;'>Tidak Bisa Di Hapus, Karena Terdaftar Dalam Jabatan...!</br>1. Biarkan Sampai Proses Semester Selesai</br>2. Ganti atau Ubah di Data Jabatan Guru<p>

		  <div class='modal-footer'>
			<button type='button' class='btn btn-primary pull-right' data-dismiss='modal'>Tutup</button>
		  </div>";
	}else if($abs!=""){
		echo "
		Data Guru</br>
		Kode : $data[kode_guru]</br>
		Nama : $data[nama_guru]</br>
		<p style='color:red;'>Tidak Bisa Di Hapus, Karena Proses Absensi Sedang Berjalan...!</br>1. Biarkan Sampai Proses Semester Selesai</br><p>

		  <div class='modal-footer'>
			<button type='button' class='btn btn-primary pull-right' data-dismiss='modal'>Tutup</button>
		  </div>";
	}
	else{
		echo "
		<p style='color:orange;'>Yakin Anda Mau menghapus Data Mapel..?</p>
		Data Guru</br>
		Kode : $data[kode_guru]</br>
		Nama : $data[nama_guru]</br>		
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
	  url: "gurucrud.php",
	  type: "POST",
	  data: {
		  "id": id,			 
		  "status": "hapus"		 
	  },
	  success:function(data){			
			window.location.href = "guru.php";			 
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
