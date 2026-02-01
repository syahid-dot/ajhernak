<?php
session_start();
include_once('proses/jadwal.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$edit = $koneksi->edit($_POST['rowid']);	
?>
<table class="table table-responsive">
	<tr>
		<td>Hari</td>
		<td>Kelas</td>
		<td>Jam Ke</td>
		<td>Guru</td>
		<td>Mapel</td>
		<td>Hapus</td>
	</tr>
	<tr>
		<td><?php echo "$edit[nama_hari]"; ?></td>
		<td><?php echo "$edit[nama_kelas]"; ?></td>
		<td><?php echo "$edit[nama_jam]"; ?></td>
		<td><?php echo "$edit[nama_guru]"; ?></td>
		<td><?php echo "$edit[nama_mapel]"; ?></td>
		<td><a href="#hapus" id="custId" data-toggle="modal" data-id="<?php echo "$edit[id_jadwal]";?>" title="edit"><i class="fa fa-trash"></i></a></td>
	</tr>
</table>
</br>
**Jika ada perubahan, proses dibawah ini..!
</br>
<div class="row">
<?php
	$mapel = $koneksi->jadwalmapel($_SESSION['idlem']);
	$guru = $koneksi->jadwalguru($_SESSION['idlem']);
?>
<section class="col-lg-2">
	<div class="mb-3 row">
		<div class="col-sm-12">
			<input type="hidden" id="idx" value="<?php echo "$_POST[rowid]"; ?>">
			<input type="hidden" id="userx" value="<?php echo "$_SESSION[idguru]"; ?>">
			<?php echo "$edit[nama_jam]"; ?>				
		</div>
	</div>
</section>
<section class="col-lg-5">
	<div class="mb-3 row">
		<div class="col-sm-12">
		<select class="form-control mapelxy" id="mapelxy">
			<option value="">Pilih Mapel</option>					
		<?php
			foreach($mapel as $mpl){
				echo "<option value='$mpl[id_mapel]'>$mpl[nama_mapel]</option>";
			}
		?>
		</select>		
		</div>
	</div>
<span id="notifmpl" style="color:red;display:none;">Data Mapel Kosong</span>	
</section>
<section class="col-lg-5">
	<div class="mb-3 row">
		<div class="col-sm-12">
		<select class="form-control guruxy" id="guruxy">
			<option value="">Pilih Guru</option>					
		<?php
			foreach($guru as $gr){
				echo "<option value='$gr[id_guru]'>$gr[nama_guru]</option>";
			}
		?>
		</select>		
		</div>
	</div>
<span id="notifgr" style="color:red;display:none;">Data Guru Kosong</span>	
</section>
</div>
<div class="modal-footer">
	<span id="animasix" style="display:none;"><img src="animasi.gif" width="50px"/></span>				  
	<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
	<button type="submit" id="ubah" class="btn btn-primary">Simpan</button>
</div>
<script type="text/javascript">
$("#mapelxy").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Mapel"
});
$("#guruxy").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Guru"
});
$('#ubah').click(function() {
	var id = $("#idx").val();	
	var user = $("#userx").val();
	var mapel = $(".mapelxy").val();	
	var guru = $(".guruxy").val();	
	if(mapel.length == "") {
		$("#notifmpl").show();
		$("#notifmpl").fadeOut(3000);
	}else if(guru.length == ""){
		$("#notifgr").show();
		$("#notifgr").fadeOut(3000);
	}else{
	$("#ubah").prop("disabled",true);
	$("#animasix").show();
	$.ajax({
	  url: "jadwalcrud.php",
	  type: "POST",
	  data: {
		  "id": id, 		  		  
		  "user": user,			  		
		  "mapel": mapel,		  		
		  "guru": guru,		  		
		  "status": "update"		 
		},
		  success:function(data){			
			window.location.href = "jadwal.php";			
			},
		})
	}
});
</script>
<?php
}else{
	header("location:../index.php");
}	
?>
