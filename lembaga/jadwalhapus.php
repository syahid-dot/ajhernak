<?php
session_start();
include_once('proses/jadwal.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$edit = $koneksi->edit($_POST['rowid']);	
?>
**Yakin Ingin Dihapus..?
<table class="table table-responsive">
	<tr>
		<td>Hari</td>
		<td>Kelas</td>
		<td>Jam Ke</td>
		<td>Guru</td>
		<td>Mapel</td>
	</tr>
	<tr>
		<td><?php echo "$edit[nama_hari]"; ?></td>
		<td><?php echo "$edit[nama_kelas]"; ?></td>
		<td><?php echo "$edit[nama_jam]"; ?></td>
		<td><?php echo "$edit[nama_guru]"; ?></td>
		<td><?php echo "$edit[nama_mapel]"; ?></td>
	</tr>
</table>
</br>

<input type="hidden" id="idy" value="<?php echo "$_POST[rowid]"; ?>">			
<div class="modal-footer">
	<span id="animasiy" style="display:none;"><img src="animasi.gif" width="50px"/></span>				  
	<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
	<button type="submit" id="konfirmasi" class="btn btn-primary">Hapus</button>
</div>
<script type="text/javascript">
$('#konfirmasi').click(function() {
	var id = $("#idy").val();			
	$("#konfirmasi").prop("disabled",true);
	$("#animasiy").show();
	$.ajax({
	  url: "jadwalcrud.php",
	  type: "POST",
	  data: {
		  "id": id,			  		
		  "status": "hapus"		 
		},
		  success:function(data){			
			window.location.href = "jadwal.php";			
		},
	})
});
</script>
<?php
}else{
	header("location:../index.php");
}	
?>
