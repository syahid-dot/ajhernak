<?php
session_start();
include_once('proses/guru.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['admin']))
{
$edit = $koneksi->edit($_POST['id']);
?>
<input type="hidden" class="form-control" id="idx" value="<?php echo "$_POST[id]"; ?>">				
<div class="mb-3 row">
	<label class="col-sm-2 col-form-label">Kode Guru</label>
	<div class="col-sm-10">
		<input type="text" class="form-control" placeholder="**Kode Yayasan/Kode GTT/NIP, (Kode Internal Sekolah)" id="kodex" value="<?php echo "$edit[kode_guru]"; ?>" autocomplete="off">
	</div>
</div>
<span id="notifkdx" style="color:red;display:none;">Kode Guru Belum Diisi</span>
<div class="mb-3 row">
	<label class="col-sm-2 col-form-label">Nama Guru</label>
	<div class="col-sm-10">
		<input type="text" class="form-control" placeholder="Nama Guru" id="namax" value="<?php echo "$edit[nama_guru]"; ?>" autocomplete="off">
	</div>
</div>
<span id="notifnmx" style="color:red;display:none;">Nama Guru Belum Diisi</span>
<div class="mb-3 row">
	<label class="col-sm-2 col-form-label">L/P</label>
	<div class="col-sm-10">
		<select class="form-control" id="jkx">
			<option value="">Pilih Jenis Kelamin</option>
			<option value="1" <?php if($edit['kelamin']==1) echo "selected"; ?>>Laki - Laki</option>
			<option value="0" <?php if($edit['kelamin']==0) echo "selected"; ?>>Perempuan</option>
		</select>
	</div>
</div>
<span id="notifjkx" style="color:red;display:none;">Jenis Kelamin Belum Dipilih</span>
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
		<input type="date" class="form-control" placeholder="Tanggal Lahir" id="tanggalx" value="<?php echo "$edit[tgl_lahir]"; ?>" autocomplete="off">
	</div>
</div>
<span id="notiftgx" style="color:red;display:none;">Tanggal Lahir Belum Diisi</span>
<div class="mb-3 row">
	<label class="col-sm-2 col-form-label">Alamat</label>
	<div class="col-sm-10">
		<input type="text" class="form-control" placeholder="Alamat Rumah-> Domisili" id="alamatx" value="<?php echo "$edit[alamat]"; ?>" autocomplete="off">
	</div>
</div>
<span id="notifalx" style="color:red;display:none;">Alamat Domisili Belum Diisi</span>
<div class="mb-3 row">
	<label class="col-sm-2 col-form-label">Pendidikan</label>
	<div class="col-sm-10">
		<select class="form-control" id="ijazahx">
			<option value="">Pilih Ijazah Terakhir</option>
			<option value="SMA" <?php if($edit['ijazah']=='SMA') echo "selected"; ?>>SMA</option>
			<option value="MA" <?php if($edit['ijazah']=='MA') echo "selected"; ?>>MA</option>
			<option value="SMK" <?php if($edit['ijazah']=='SMK') echo "selected"; ?>>SMK</option>
			<option value="S1" <?php if($edit['ijazah']=='S1') echo "selected"; ?>>S1</option>
			<option value="S2" <?php if($edit['ijazah']=='S2') echo "selected"; ?>>S2</option>
			<option value="S3" <?php if($edit['ijazah']=='S3') echo "selected"; ?>>S3</option>
		</select>
	</div>
</div>
<span id="notifijx" style="color:red;display:none;">Pendidikan Terakhir Belum Dipilih</span>
<div class="mb-3 row">
	<label class="col-sm-2 col-form-label">Kampus / Lembaga</label>
	<div class="col-sm-10">
		<input type="text" class="form-control" placeholder="Nama Kampus/Lembaga Terakhir" id="kampusx" value="<?php echo "$edit[kampus]"; ?>" autocomplete="off">
	</div>
</div>
<span id="notifkmx" style="color:red;display:none;">Nama Kampus/Lembaga Belum Diisi</span>
<div class="mb-3 row">
	<label class="col-sm-2 col-form-label">username</label>
	<div class="col-sm-10">
		<input type="text" class="form-control" placeholder="Username" id="usernamex" value="<?php echo "$edit[username]"; ?>" autocomplete="off">
	</div>
</div>
<span id="notifusx" style="color:red;display:none;">Username Belum Diisi</span>
<div class="mb-3 row">
	<label class="col-sm-2 col-form-label">Password</label>
	<div class="col-sm-10">
		<input type="text" class="form-control" placeholder="Password" id="passwordx" value="<?php echo "$edit[password]"; ?>" autocomplete="off">
	</div>
</div>
<span id="notifpsx" style="color:red;display:none;">Password Belum Diisi</span>
<div class="modal-footer">
  <span id="animasix" style="display:none;"><img src="animasi.gif" width="50px"/></span>
  <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
  <button type="submit" class="btn btn-primary" id="ubah">Simpan</button>
</div>
<script type="text/javascript">
$("#ubah").click(function(){
	var id = $("#idx").val();
	var kode = $("#kodex").val();
	var nama = $("#namax").val();
	var jk = $("#jkx").val();
	var tempat = $("#tempatx").val();
	var tanggal = $("#tanggalx").val();
	var alamat = $("#alamatx").val();
	var ijazah = $("#ijazahx").val();
	var kampus = $("#kampusx").val();
	var user = $("#usernamex").val();
	var pass = $("#passwordx").val();
if(kode.length==""){
    $("#notifkdx").show();
    $("#notifkdx").fadeOut(3000);
}else if(nama.length==""){
    $("#notifnmx").show();
    $("#notifnmx").fadeOut(3000);
}else if(jk.length==""){
    $("#notifjkx").show();
    $("#notifjkx").fadeOut(3000);
}else if(tempat.length==""){
    $("#notiftmx").show();
    $("#notiftmx").fadeOut(3000);
}else if(tanggal.length==""){
    $("#notiftgx").show();
    $("#notiftgx").fadeOut(3000);
}else if(alamat.length==""){
    $("#notifalx").show();
    $("#notifalx").fadeOut(3000);
}else if(ijazah.length==""){
    $("#notifijx").show();
    $("#notifijx").fadeOut(3000);
}else if(kampus.length==""){
    $("#notifkmx").show();
    $("#notifkmx").fadeOut(3000);
}else if(user.length==""){
    $("#notifusx").show();
    $("#notifusx").fadeOut(3000);
}else if(pass.length==""){
    $("#notifpsx").show();
    $("#notifpsx").fadeOut(3000);
}else{
	$("#ubah").prop("disabled",true);
	$("#animasix").show();
	$.ajax({
		url : "gurucrud.php",
		method : "POST",
		data : {
			"id":id,
			"kode":kode,
			"nama":nama,
			"jk":jk,
			"tempat":tempat,
			"tanggal":tanggal,
			"alamat":alamat,
			"ijazah":ijazah,
			"kampus":kampus,
			"user":user,
			"pass":pass,
			"status":"update"
		},
		success: function(data){
			window.location = "guru.php"			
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
