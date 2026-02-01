<?php
session_start();
include_once('proses/akses.php');
$user = new database();
if(isset($_SESSION['admin']))
{
$sub = $user->submenu($_POST['id']);
?>
<div class="mb-3 row">
	<?php
	foreach($sub as $row){
	?>
	<div class="col-sm-6">
		<input type="checkbox" name="sub[]" class="sub" value="<?php echo "$row[id_submenu]#$_POST[id]"; ?>"><?php echo " $row[nama_submenu] "; ?>
	</div>	
	<?php			
	}
	?>		
</div>
<span id="notifsb" style="color:red;display:none;">Nama Sub Menu Belum Ada Yang Dipilih</span>
<div class="modal-footer">
	<span id="animasiy" style="display:none;"><img src="animasi.gif" width="50px"/></span>
	<button type="button" class="btn btn-danger tutup">Tutup</button>
	<button type="submit" id="kirim" class="btn btn-primary">Simpan</button>
</div>
<script language="javascript" type="text/javascript">
$("#kirim").click(function() {
	var sub = new Array();
	var sb = $('.sub:checked');
	var nama = $("#nama").val();
	$('.sub:checked').each(function(){		
		sub.push($(this).val());    
	});
	if(sb.length == 0){
		$("#notifsb").show();
		$("#notifsb").fadeOut(3000);
	}else{
		$("#kirim").prop("disabled",true);
			$("#animasiy").show();
			$.ajax({
				url : "aksescrud.php",
				method : "POST",
				data : {"nama":nama, "sub":sub, "status":"submenu"},
				success: function(data){
					$.ajax({
					url : "akseslihat.php",
					method : "POST",
					data : {"nama":nama},
						success: function(data){
							$("#submenu").modal("hide");
							$('#tampilsub').html(data);
						},
					})
				}
			});
	}
});
$(".tutup").click(function() {
	$("#submenu").modal("hide");
	var id = $(".sub").val();
	var tmp = id.split("#");
	$('.menu:checked').each(function(){
		var idx = $(this).val();
		if(tmp[1]===idx){
			this.checked=false;
		}
	});
});
</script>
<?php
}else{
	header("location:index.php");
}
?>