<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/abs_kegiatan.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$edit = $koneksi->edit($_POST['rowid']);
echo "Nama : $edit[nama_murid]</br>
Kegiatan : $edit[nama_kegiatan]</br>
Kelas : $edit[nama_kelas]</br>
Tanggal : $edit[tanggal]
";
?>
	<input type="hidden" id="id" value="<?php echo "$_POST[rowid]"; ?>">	
	<input type="hidden" id="kelas" value="<?php echo "$edit[id_kelas]"; ?>">	
	<input type="hidden" id="kegiatan" value="<?php echo "$edit[id_kegiatan]"; ?>">	
	<input type="hidden" id="tanggal" value="<?php echo "$edit[tanggal]"; ?>">	
	<p>Jika Ada Perubahan, Silahkan Ubah Keterangan Di Bawah Ini</p>
	<select class="ck">
		<option value="m"<?php if($edit['ck']=="m"){ echo "selected"; }?>>m</option>
		<option value="s"<?php if($edit['ck']=="s"){ echo "selected"; }?>>s</option>
		<option value="i"<?php if($edit['ck']=="i"){ echo "selected"; }?>>i</option>
		<option value="a"<?php if($edit['ck']=="a"){ echo "selected"; }?>>a</option>
	</select>
  <div class="modal-footer">
	<span id="animasiz" style="display:none;"><img src="animasi.gif" width="50px"/></span>
	<button type="button" id="tutup" class="btn btn-warning" data-dismiss="modal">Tutup</button>
	<button type="submit" id="ubah" class="btn btn-primary">Simpan</button>
  </div>
<script>
$(document).ready(function(){	 
	$('#ubah').click(function(){
	$("#animasiz").show();
	var id = $("#id").val();
	var kls = $("#kelas").val();
	var kgt = $("#kegiatan").val();
	var tgl = $("#tanggal").val();
	var ck = $(".ck").val();	
		$.ajax({
			url : "abs_kegiatancrud.php",
			method : "POST",
			data : {
				"id" : id,				
				"ck" : ck,
				"status" : "update",
			},
			success: function(){
				$.ajax({
					url : "abs_kegiatanedit2.php",
					method : "POST",
					data : {
						"kls" : kls,
						"kgt" : kgt,
						"tgl" : tgl,
					},
					success: function(data){
						$("#animasiz").hide();						
						$("#editku").modal("hide");
						$('.bungkustbl').html(data);
						$("#pesan").show();
						$("#pesan").fadeOut(3000);
					}
				});	
			}
		});	
	});
});
</script>  
<?php
}else{
	header("location:../index.php");
}
?>