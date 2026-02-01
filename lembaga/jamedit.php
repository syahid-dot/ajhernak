<?php
session_start();
include_once('proses/jam.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$edit = $koneksi->edit($_POST['rowid']);
?>
<div class="row">
<section class="col-lg-6">
<input type="hidden" id="gurux" value="<?php echo "$_SESSION[idguru]"; ?>">				
<input type="hidden" id="idnya" value="<?php echo "$edit[id_jam]"; ?>">
<div class="mb-3 row">
	<input type="text" value="<?php echo "$edit[nama_hari]"; ?>" class="hari1 form-control" id="hari1" disabled>	
</div>
<div class="mb-3 row">
	<input type="text" value="<?php echo "$edit[nama_jam]"; ?>" class="nama1 form-control" id="nama1">	
</div>
<span id="notifnm" style="color:red;display:none;">nama Jam Belum Diisi</span>
<div class="mb-3 row">	
	<input type="text" placeholder="Dari Jam" id="awal" value="<?php echo "$edit[jam_awal]"; ?>" class="awal form-control">
</div>
<div class="mb-3 row">	
	<input type="text" placeholder="Sampai Jam" id="akhir" value="<?php echo "$edit[jam_akhir]"; ?>" class="akhir form-control">
</div>
</section>
<span id="notifjamx" style="color:red;display:none;">Ada Jam Yang Belum Diisi atau ada format yang salah</span>
</div>
<div class="modal-footer">
	<span id="animasix" style="display:none;"><img src="animasi.gif" width="50px"/></span>
	<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
	<button type="submit" id="ubah" class="btn btn-primary">Ubah</button>
</div>
<script type="text/javascript">
$(document).ready(function(){
	$(".awal").mask("00:00");
	$(".akhir").mask("00:00");		
});
$('#ubah').click(function() {	
	var idnya = $("#idnya").val();
	var guru = $("#gurux").val();
	var nama = $("#nama1").val();
	var awal = $("#awal").val();
	var akhir = $("#akhir").val();	
	if(nama.length==""){
		$("#notifnm").show();
		$("#notifnm").fadeOut(3000);
	}else if(awal.length!=5){
		$("#notifjamx").show();
		$("#notifjamx").fadeOut(3000);
	}else if(akhir.length!=5){
		$("#notifjamx").show();
		$("#notifjamx").fadeOut(3000)
	}else{
	$("#ubah").prop("disabled",true);
	$("#animasix").show();
	$.ajax({
	  url: "jamcrud.php",
	  type: "POST",
	  data: {
		  "idnya": idnya,			 
		  "guru": guru,			 
		  "nama": nama,			 
		  "awal": awal,			 
		  "akhir": akhir,			 
		  "status": "update"		 
	  },
		  success:function(data){
			window.location.href = "jam.php";
			}
		})
	}
});
</script>
<?php
}else{
	header("location:../index.php");
}	
?>
