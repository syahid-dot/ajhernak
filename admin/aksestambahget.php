<?php
session_start();
include_once('proses/akses.php');
$user = new database();
if(isset($_SESSION['admin']))
{
$kelas = $user->kelas($_SESSION['sekolah']);
$guru = $user->guru($_SESSION['sekolah']);
$menu = $user->menu();
?>
<div class="mb-3 row">
<input type="hidden" name="status" value="simpan">
	<label class="col-sm-2 col-form-label">Kelas</label>
	<div class="col-sm-10">
		<input type="checkbox" name="kelasx" id="kelasx">Pilih Semua
	</div>
</div>
<div class="mb-3 row">
	<?php
	if (is_array($kelas) || is_object($kelas)){
	foreach($kelas as $row){
	?>
	<div class="col-sm-2">
		<?php
			$akses = $user->akseskelas($_POST['id'], $row['id_kelas']);
			if(is_null($akses)){
		?>
			<input type="checkbox" name="kelas[]" class="kelas" value="<?php echo "$row[id_kelas]"; ?>"><?php echo " $row[nama_kelas] "; ?>
		<?php
			}else{
		?>
			<input type="checkbox" name="kelas[]" class="kelas" value="<?php echo "$row[id_kelas]"; ?>"checked><?php echo " $row[nama_kelas] "; ?>
		<?php
			}
		echo "</div>";
		}
		?>	
	<?php
	}
	?>
</div>
<span id="notifkl" style="color:red;display:none;">Nama Kelas Belum Ada Yang Dipilih</span>
<div class="mb-3 row">
	<label class="col-sm-2 col-form-label">guru</label>
	<div class="col-sm-10">
		<input type="checkbox" name="gurux" id="gurux">Pilih Semua
	</div>
</div>
<div class="mb-3 row">
	<?php
	foreach($guru as $row){
	?>
	<div class="col-sm-2">
		<?php
			$akses = $user->aksesguru($_POST['id'], $row['id_guru']);
			if(is_null($akses)){
		?>
			<input type="checkbox" name="guru[]" class="guru" value="<?php echo "$row[id_guru]"; ?>"<?php if($_POST['id']==$row['id_guru']){ echo "checked"; } ?>><?php echo " $row[nama_guru] "; ?>
		<?php
			}else{
		?>
			<input type="checkbox" name="guru[]" class="guru" value="<?php echo "$row[id_guru]"; ?>" checked><?php echo " $row[nama_guru] "; ?>
		<?php
			}
	echo "</div>";
	}
	?>
</div>
	</div>
</div>
<span id="notifgr" style="color:red;display:none;">Nama Guru Belum Ada Yang Dipilih</span>
<div class="mb-3 row">
	<label class="col-sm-2 col-form-label">Daftar Menu</label>	
</div>
<div class="mb-3 row">
	<?php	
	foreach($menu as $row){
		$sub = $user->sub($row['id_menu']);
	if(is_null($sub)){
	?>
	<div class="col-sm-2">
		<?php
			$akses = $user->aksesmenu($_POST['id'], $row['id_menu']);
			if(is_null($akses)){
		?>
			<input type="checkbox" name="menu[]" class="menux" data-id="<?php echo "$row[id_menu]"; ?>"><?php echo " $row[nama_utama] "; ?>
		<?php
			}else{
		?>
			<input type="checkbox" name="menu[]" class="menux" data-id="<?php echo "$row[id_menu]"; ?>" checked><?php echo " $row[nama_utama] "; ?>
		<?php
			}
		?>
	</div>
	<?php
	}else{
	?>
	<div class="col-sm-2">
		<?php
			$akses = $user->aksesmenu($_POST['id'], $row['id_menu']);
			if(is_null($akses)){
		?>
			<input type="checkbox" name="menu[]" data-id="<?php echo "$row[id_menu]"; ?>" class="menu" value="<?php echo "$row[id_menu]"; ?>"><?php echo " $row[nama_utama] "; ?>
		<?php
			}else{
		?>
			<input type="checkbox" name="menu[]" data-id="<?php echo "$row[id_menu]"; ?>" class="menu" value="<?php echo "$row[id_menu]"; ?>"checked><?php echo " $row[nama_utama] "; ?>
		<?php
			}
		?>
	</div>
	<?php
		}
	}
	?>	
</div>
<script language="javascript" type="text/javascript">
$("#kelasx").change(function() {
	if (this.checked) {
		$(".kelas").each(function() {
			this.checked=true;
		});
	} else {
		$(".kelas").each(function() {
			this.checked=false;
		});
	}
});
$("#gurux").change(function() {
	if (this.checked) {
		$(".guru").each(function() {
			this.checked=true;
		});
	} else {
		$(".guru").each(function() {
			this.checked=false;
		});
	}
});
$(".menu").change(function() {	
	var id = $(this).data('id');
	var nama = $("#nama").val();
	if (this.checked==true) {
	$("#submenu").modal({backdrop: 'static', keyboard: false});
		$.ajax({
			url : "aksesmenu.php",
			method : "POST",
			data : {"id":id, "nama":nama},
			success: function(data){
				$('.submenu').html(data);
			}
		});
	} else {
		$.ajax({
			url : "aksescrud.php",
			method : "POST",
			data : {"menu":id, "nama":nama, "status":"delsub"},
			success: function(data){
				$.ajax({
				url : "akseslihat.php",
				method : "POST",
				data : {"nama":nama},
					success: function(data){
						$('#tampilsub').html(data);
					},
				})
			}
		});
	}
});
$(".menux").change(function() {
	if (this.checked==true) {
	var menu = $(this).data('id');
	var nama = $("#nama").val();
		$.ajax({
			url : "aksescrud.php",
			method : "POST",
			data : {"menu":menu, "nama":nama, "status":"menu"},	
			success: function(data){
				$.ajax({
				url : "akseslihat.php",
				method : "POST",
				data : {"nama":nama},
					success: function(data){
						$('#tampilsub').html(data);
					},
				})
			}
		});
	} else {
	var menu = $(this).data('id');
	var nama = $("#nama").val();
		$.ajax({
			url : "aksescrud.php",
			method : "POST",
			data : {"menu":menu, "nama":nama, "status":"delmenu"},
			success: function(data){
				$.ajax({
				url : "akseslihat.php",
				method : "POST",
				data : {"nama":nama},
					success: function(data){
						$('#tampilsub').html(data);
					},
				})
			}
		});
	}
});
</script>
<?php
}else{
	header("location:index.php");
}
?>