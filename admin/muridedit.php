<?php
session_start();
include_once('proses/murid.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['admin']))
{
$edit = $koneksi->edit($_POST['id']);
$kelas = $koneksi->kelas($_SESSION['sekolah']);
?>
<input type="hidden" class="form-control" id="idx" value="<?php echo "$_POST[id]"; ?>">				
<div class="mb-3 row">						  
<label class="col-sm-2 col-form-label">Kelas</label>
<div class="col-sm-10">
	<select class="form-control" name="kelas" id="kelasy" required>
		<option value="">Pilih Kelas</option>
	<?php
		foreach($kelas as $kls){
	?>
		<option value="<?php echo "$kls[id_kelas]"; ?>"<?php if($kls['id_kelas']==$edit['id_kelas']){ echo "selected"; } ?>><?php echo "$kls[nama_kelas]"; ?></option>
	<?php
		}
	?>
	</select>
</div>
</div>
<span id="notifklx" style="color:red;display:none;">Belum ada Kelas yang di pilih</span>
<div class="mb-3 row">
	<label class="col-sm-2 col-form-label">NIS</label>
	<div class="col-sm-10">
		<input type="text" class="form-control" placeholder="**NIS" id="nisx" value="<?php echo "$edit[nis]"; ?>" autocomplete="off">
	</div>
</div>
<span id="notifnix" style="color:red;display:none;">NIS Belum Diisi</span>
<div class="mb-3 row">
	<label class="col-sm-2 col-form-label">Nama Murid</label>
	<div class="col-sm-10">
		<input type="text" class="form-control" placeholder="Nama Murid" id="namax" value="<?php echo "$edit[nama_murid]"; ?>" autocomplete="off">
	</div>
</div>
<span id="notifnmx" style="color:red;display:none;">Nama Murid Belum Diisi</span>		
<div class="mb-3 row">
	<label class="col-sm-2 col-form-label">Tempat</label>
	<div class="col-sm-10">
		<input type="text" class="form-control" placeholder="Tempat Lahir" id="tempatx" value="<?php echo "$edit[tempat]"; ?>" autocomplete="off">
	</div>
</div>
<span id="notiftmx" style="color:red;display:none;">Tempat Lahir Belum Diisi</span>
<div class="mb-3 row">
	<label class="col-sm-2 col-form-label">Tanggal</label>
	<div class="col-sm-10">
		<input type="date" class="form-control" placeholder="Tanggal Lahir" id="tanggalx" value="<?php echo "$edit[tanggal]"; ?>" autocomplete="off">
	</div>
</div>
<span id="notiftgx" style="color:red;display:none;">Tanggal Lahir Belum Diisi</span>
<div class="mb-3 row">
	<label class="col-sm-2 col-form-label">L/P</label>
	<div class="col-sm-10">
		<select class="form-control" id="jkx">
			<option value="">Pilih Jenis Kelamin</option>
			<option value="1" <?php if($edit['jenis_kelamin']==1) echo "selected"; ?>>Laki - Laki</option>
			<option value="0" <?php if($edit['jenis_kelamin']==0) echo "selected"; ?>>Perempuan</option>
		</select>
	</div>
</div>
<span id="notifjkx" style="color:red;display:none;">Jenis Kelamin Belum Dipilih</span>
<div class="mb-3 row">
	<label class="col-sm-2 col-form-label">Alamat</label>
	<div class="col-sm-10">
		<input type="text" class="form-control" placeholder="Alamat Rumah-> Domisili" id="alamatx" value="<?php echo "$edit[alamat_murid]"; ?>" autocomplete="off">
	</div>
</div>
<span id="notifalx" style="color:red;display:none;">Alamat Domisili Belum Diisi</span>
<div class="mb-3 row">
	<label class="col-sm-2 col-form-label"> Asal Sekolah</label>
	<div class="col-sm-10">
		<input type="text" class="form-control" placeholder="Asal Sekolah" id="sekolahx" value="<?php echo "$edit[asal_sekolah]"; ?>" autocomplete="off">
	</div>
</div>
<span id="notifsex" style="color:red;display:none;">Asal Sekolah Belum Diisi</span>
<div class="modal-footer">
  <span id="animasix" style="display:none;"><img src="animasi.gif" width="50px"/></span>
  <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
  <button type="submit" class="btn btn-primary" id="ubah">Simpan</button>
</div>
<script type="text/javascript">
$("#ubah").click(function(){
	var id = $("#idx").val();
	var kelas = $("#kelasy").val();
	var nis = $("#nisx").val();
	var nama = $("#namax").val();	
	var tempat = $("#tempatx").val();
	var tanggal = $("#tanggalx").val();
	var jk = $("#jkx").val();
	var alamat = $("#alamatx").val();
	var sekolah = $("#sekolahx").val();	
if(kelas.length==""){
    $("#notifklx").show();
    $("#notifklx").fadeOut(3000);
}else if(nis.length==""){
    $("#notifnix").show();
    $("#notifnix").fadeOut(3000);
}else if(nama.length==""){
    $("#notifnmx").show();
    $("#notifnmx").fadeOut(3000);
}else if(tempat.length==""){
    $("#notiftmx").show();
    $("#notiftmx").fadeOut(3000);
}else if(tanggal.length==""){
    $("#notiftgx").show();
    $("#notiftgx").fadeOut(3000);
}else if(jk.length==""){
    $("#notifjkx").show();
    $("#notifjkx").fadeOut(3000);
}else if(alamat.length==""){
    $("#notifalx").show();
    $("#notifalx").fadeOut(3000);
}else if(sekolah.length==""){
    $("#notifsex").show();
    $("#notifsex").fadeOut(3000);
}else{
	$("#ubah").prop("disabled",true);
	$("#animasix").show();
	$.ajax({
		url : "muridcrud.php",
		method : "POST",
		data : {
			"id":id,
			"kelas":kelas,
			"nis":nis,
			"nama":nama,			
			"tempat":tempat,
			"tanggal":tanggal,
			"jk":jk,
			"alamat":alamat,
			"sekolah":sekolah,			
			"status":"update"
		},
		success: function(data){
			window.location = "murid.php"			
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
