<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/bayarlain.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();

$tampil = $koneksi->cetak($_POST['id']);
?>
<table class="table table-bordered table-striped">
<thead>
	<tr>
		<th>#</th>
		<th>Pembayaran</th>
		<th>Nama Murid</th>
		<th>Kelas</th>		
		<th>Keterangan</th>
		<th>Nominal</th>
	</tr>
</thead>
<tbody>
<?php
$no=1;
if (is_array($tampil) || is_object($tampil))
{
foreach($tampil as $tmp){
?>
	<tr>
		<td><?php echo "$no"; ?></td>
		<td><?php echo "$tmp[jenismasuk]"; ?></td>
		<td><?php echo "$tmp[nama_murid]"; ?></td>
		<td><?php echo "$tmp[nama_kelas]"; ?></td>		
		<td><?php echo "$tmp[keterangan]"; ?></td>		
		<td><?php echo "Rp " . number_format($tmp['nominal'],0,',','.'); ?></td>
	</tr>
<?php
$no++;
	}
}
?>
</tbody>
</table>
<input type="hidden" class="form-control" id="aidi" name="aidi" value="<?php echo $_POST['id']; ?>">
<div class="modal-footer">			  
	<span id="animasix" style="display:none;"><img src="animasi.gif" width="50px"/></span>
	<button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
	<button type="button" class="btn btn-primary" id="hapusaja">Hapus</button>
</div>
<script type="text/javascript">
$(document).ready(function(){
	$("#hapusaja").click(function() {
	$("#hapusaja").prop("disabled",true);
	$("#animasix").show();
	var id = $("#aidi").val();
		$.ajax({
			url : "bayarlaincrud.php",
			method : "POST",
			data : {"id":id, "status":"hapus"},
			success: function(data){
				window.location = "bayarlain.php"			
			}
		});
	})
}); 
</script>