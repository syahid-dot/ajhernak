<?php
session_start();
include_once('proses/jam.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$hapus = $koneksi->edit($_POST['rowid']);
$jadwal = $koneksi->jadwal($_POST['rowid']);
$id = isset($jadwal['id_jadwal']) ? $jadwal['id_jadwal'] : '';
	if($id!=""){
		echo "
		Data Jam</br>
		Jam : $hapus[nama_jam]</br>
		Dari : $hapus[jam_awal]</br>
		Sampai : $hapus[jam_akhir]</br>
		Hari : $hapus[nama_hari]</br>
		<p style='color:red;'>Tidak Bisa Di Hapus, Karena Dalam Proses Absensi Sedang Berjalan...!</br>1. Biarkan Sampai Proses Semester Selesai</br>2. Ganti atau Ubah di Data Jadwal<p>

		  <div class='modal-footer'>
			<button type='button' class='btn btn-primary pull-right' data-dismiss='modal'>Tutup</button>
		  </div>";
	}
	else{
		echo "
		<p style='color:orange;'>Yakin Anda Mau menghapus Data Jam..?</p>
		Jam : $hapus[nama_jam]</br>
		Dari : $hapus[jam_awal]</br>
		Sampai : $hapus[jam_akhir]</br>
		Hari : $hapus[nama_hari]</br>
		";
		?>
		<input type="hidden" class="form-control" id="id" value="<?php echo "$hapus[id_jam]"; ?>">
		<div class="modal-footer">
			<span id="animasiy" style="display:none;"><img src="animasi.gif" width="50px"/></span>
			<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
			<button type="submit" id="konfirmasi" class="btn btn-primary">Hapus</button>
		</div>
<script type="text/javascript">
$('#konfirmasi').click(function() {	
	var id = $("#id").val();		
	$("#konfirmasi").prop("disabled",true);
	$("#animasiy").show();
	$.ajax({	
	  url: "jamcrud.php",
	  type: "POST",
	  data: {
		  "id": id,			 
		  "status": "hapus"		 
	  },
	  success:function(data){			
			window.location.href = "jam.php";			 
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
