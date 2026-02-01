<?php
session_start();
include_once('proses/jabatan.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['admin']))
{
$tmp = explode("#",$_POST['id']);
$jabatan = $koneksi->jabatanguru($tmp[0]);
$jd = isset($jabatan['id_jabatanguru']) ? $jabatan['id_jabatanguru'] : '';
	if($jd!=""){
		echo "
		Data Mapel</br>
		Mapel : $tmp[1]</br>
		<p style='color:red;'>Tidak Bisa Di Hapus, Karena Posisi Jabatan Sedang Berjalan...!</br>1. Biarkan Sampai Proses Semester Selesai</br>2. Ganti atau Ubah di Data Jabatan<p>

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
	  url: "jabatancrud.php",
	  type: "POST",
	  data: {
		  "id": id,			 
		  "status": "hapus"		 
	  },
	  success:function(data){			
			window.location.href = "jabatan.php";			 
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
