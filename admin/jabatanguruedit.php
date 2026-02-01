<?php
session_start();
include_once('proses/jabatan.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['admin']))
{
$edit = $koneksi->editguru($_POST['id']);
$guru = $koneksi->guru($_SESSION['sekolah']);
$jabatan = $koneksi->jabatan($_SESSION['sekolah']);
?>
<input type="hidden" class="form-control" id="idx" value="<?php echo "$_POST[id]"; ?>">				
<div class="mb-3 row">
	<label class="col-sm-2 col-form-label">Nama Guru</label>
	<div class="col-sm-10">
	<select class="form-control" name="gurux" id="gurux" required>
		<option value="">Pilih Guru</option>
		<?php
			foreach($guru as $gr){
		?>
		<option value="<?php echo "$gr[id_guru]"; ?>"<?php if($gr['id_guru']==$edit['id_guru']){ echo "selected"; } ?>><?php echo "$gr[kode_guru]#$gr[nama_guru]"; ?></option>
		<?php
		}
		?>
	</select>
	</div>
</div>
<span id="notifnamax" style="color:red;display:none;">Guru Belum Dipilih</span>
<div class="mb-3 row">
	<label class="col-sm-2 col-form-label">Jabatan</label>
	<div class="col-sm-10">
	<select class="form-control" name="jabatanx" id="jabatanx" required>
		<option value="">Pilih Jabatan</option>
		<?php
			foreach($jabatan as $jb){
		?>
		<option value="<?php echo "$jb[id_jbt]"; ?>"<?php if($jb['id_jbt']==$edit['id_jbt']){ echo "selected"; } ?>><?php echo "$jb[nama_jbt]"; ?></option>
		<?php
		}
		?>
	</select>
	</div>
</div>
<span id="notifjabax" style="color:red;display:none;">Jabatan Belum Dipilih</span>			
<div class="modal-footer">
  <span id="animasiy" style="display:none;"><img src="animasi.gif" width="50px"/></span>
  <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
  <button type="submit" class="btn btn-primary" id="ubah">Ubah</button>
</div>
<script type="text/javascript">
$("#gurux").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Guru"
});
$("#ubah").click(function(){
	var id = $("#idx").val();
	var nama = $("#gurux").val();
	var jabatan = $("#jabatanx").val();	
if(nama.length==""){
    $("#notifnamax").show();
    $("#notifnamax").fadeOut(3000);
}else if(jabatan.length==""){
    $("#notifjabax").show();
    $("#notifjabax").fadeOut(3000);
}else{
	$("#ubah").prop("disabled",true);
	$("#animasiy").show();
	$.ajax({
		url : "jabatancrud.php",
		method : "POST",
		data : {"id":id,"nama":nama, "jabatan":jabatan, "status":"updateguru"},
		success: function(data){
			window.location = "jabatanguru.php"			
		}
	});
}
})
</script>
<?php
}else{
	header("location:../index.php");
}	
?>
