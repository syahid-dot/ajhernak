<?php
session_start();
include_once('proses/atursms.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['admin']))
{
$data = $koneksi->datahapus($_POST['id']);
$jabatan = $koneksi->jabatanhapus($_POST['tapel']);
$absen = $koneksi->absenhapus($_POST['tapel']);
$jadwal = $koneksi->jadwalhapus($_POST['tapel']);
$jbt = isset($absen['id_jabatan_guru']) ? $absen['id_jabatan_guru'] : '';
$abs = isset($absen['id_absen_mapel']) ? $absen['id_absen_mapel'] : '';
$jdwl = isset($jadwal['id_jadwal']) ? $jadwal['id_jadwal'] : '';
$aktif;
if($data['aktif']==1){
	$aktif = "Aktif";
}else{
	$aktif = "Tidak Aktif";
}
	if($jbt!=""){
		echo "
		Data Tapel</br>
		Tapel : $data[nama_tapel]</br>
		Semester : $data[nama_semester]</br>
		Keterangan : $aktif</br>
		<p style='color:red;'>Tidak Bisa Di Hapus, Karena Struktur jabatan Sedang Berjalan...!</br>1. Biarkan Sampai Proses Semester Selesai</br><p>

		  <div class='modal-footer'>
			<button type='button' class='btn btn-primary pull-right' data-dismiss='modal'>Tutup</button>
		  </div>";
	}
	else if($abs!=""){
		echo "
		Data Tapel</br>
		Tapel : $data[nama_tapel]</br>
		Semester : $data[nama_semester]</br>
		Keterangan : $aktif</br>
		<p style='color:red;'>Tidak Bisa Di Hapus, Karena Proses Absensi Sedang Berjalan...!</br>1. Biarkan Sampai Proses Semester Selesai</br><p>

		  <div class='modal-footer'>
			<button type='button' class='btn btn-primary pull-right' data-dismiss='modal'>Tutup</button>
		  </div>";
	}
	else if($jdwl!=""){
		echo "
		Data Tapel</br>
		Tapel : $data[nama_tapel]</br>
		Semester : $data[nama_semester]</br>
		Keterangan : $aktif</br>
		<p style='color:red;'>Tidak Bisa Di Hapus, Karena Proses Jadwal Sedang Berjalan...!</br>1. Biarkan Sampai Proses Semester Selesai</br><p>

		  <div class='modal-footer'>
			<button type='button' class='btn btn-primary pull-right' data-dismiss='modal'>Tutup</button>
		  </div>";
	}
	else{
		echo "
		<p style='color:orange;'>Yakin Anda Mau menghapus Data Mapel..?</p>
		Data Tapel</br>
		Tapel : $data[nama_tapel]</br>
		Semester : $data[nama_semester]</br>
		Keterangan : $aktif</br>		
		";
		?>
		<input type="hidden" class="form-control" id="id" value="<?php echo "$_POST[id]"; ?>">
		<input type="hidden" class="form-control" id="tapelz" value="<?php echo "$_POST[tapel]"; ?>">
		<input type="hidden" class="form-control" id="smsz" value="<?php echo "$data[id_sms]"; ?>">
		<div class="modal-footer">
			<span id="animasiz" style="display:none;"><img src="animasi.gif" width="50px"/></span>
			<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
			<button type="submit" id="konfirmasi" class="btn btn-danger">Hapus</button>
		</div>
<script type="text/javascript">
$('#konfirmasi').click(function() {	
	var id = $("#id").val();		
	var tapel = $("#tapelz").val();	
	var sms = $("#smsz").val();	
	$("#konfirmasi").prop("disabled",true);
	$("#animasiz").show();
	$.ajax({	
	  url: "atursmscrud.php",
	  type: "POST",
	  data: {
		  "id": id,			 
		  "tapel": tapel,		 
		  "sms": sms,		 
		  "status": "hapus"		 
	  },
	  success:function(data){			
			window.location.href = "atursms.php";			 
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
