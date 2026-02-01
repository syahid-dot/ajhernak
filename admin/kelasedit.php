<?php
session_start();
include_once('proses/kelas.php');
//buat objek dari class database(instansiasi/buat objek)
$user = new database();
if(isset($_SESSION['admin']))
{
$edit = $user->edit($_POST['id']);
$lama = $user->lembaga($_SESSION['sekolah']);
$jurusan = $user->jurusan($_SESSION['sekolah']);
?>
<input type="hidden" class="form-control" id="idx" value="<?php echo "$_POST[id]"; ?>">				
<div class="mb-3 row">						  
	<label class="col-sm-2 col-form-label">Jurusan</label>
	<div class="col-sm-10">
		<select class="form-control" name="jurusanx" id="jurusanx" required>
			<option value="">Pilih Jurusan</option>
		<?php
			foreach($jurusan as $jrs){
		?>
			<option value="<?php echo "$jrs[id_jurusan]"; ?>"<?php if($jrs['id_jurusan']==$edit['id_jurusan']){ echo "selected"; } ?>><?php echo "$jrs[nama_jurusan]"; ?></option>
		<?php
			}
		?>
		</select>
	</div>
</div>
<span id="notifjrsx" style="color:red;display:none;">Belum ada Jurusan yang di pilih</span>
<div class="mb-3 row">						  
	<label class="col-sm-2 col-form-label">Jenjang Kelas</label>
	<div class="col-sm-10">
		<select class="form-control" name="jenjangx" id="jenjangx" required>
			<option value="">Pilih Jenjang</option>
		<?php
			for($i=1; $i<=$lama['lamapendidikan']; $i++){
		?>
			<option value="<?php echo "$i"; ?>"<?php if($i==$edit['jenjang']){ echo "selected"; } ?>><?php echo "$i"; ?></option>
		<?php
			}
		?>
		</select>
	</div>
</div>
<span id="notifjnjx" style="color:red;display:none;">Belum ada Jenjang Kelas yang di pilih</span>
<div class="mb-3 row">						  
	<label class="col-sm-2 col-form-label">Nama Kelas</label>
	<div class="col-sm-10">
		<input type="text" class="form-control" id="kelasx" name="kelasx" autocomplete="off" placeholder="Nama Kelas" value="<?php echo "$edit[nama_kelas]"; ?>" required>						
	</div>
</div>
<span id="notifklsx" style="color:red;display:none;">Nama Kelas Tidak Boleh Kosong</span>
<div class="modal-footer">
  <span id="animasix" style="display:none;"><img src="animasi.gif" width="50px"/></span>
  <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
  <button type="submit" class="btn btn-primary" id="ubah">Simpan</button>
</div>
<script type="text/javascript">
$("#ubah").click(function(){
	var id = $("#idx").val();
	var jurusan = $("#jurusanx").val();
	var jenjang = $("#jenjangx").val();
	var kelas = $("#kelasx").val();
if(jurusan.length==""){
    $("#notifjrsx").show();
    $("#notifjrsx").fadeOut(3000);
}else if(jenjang.length==""){
    $("#notifjnjx").show();
    $("#notifjnjx").fadeOut(3000);
}else if(kelas.length==""){
    $("#notifklsx").show();
    $("#notifklsx").fadeOut(3000);
}else{
	$("#ubah").prop("disabled",true);
	$("#animasix").show();
	$.ajax({
		url : "kelascrud.php",
		method : "POST",
		data : {
			"id":id,
			"jurusan":jurusan,
			"jenjang":jenjang,
			"kelas":kelas,			
			"status":"update"
		},
		success: function(data){
			window.location = "kelas.php"			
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
