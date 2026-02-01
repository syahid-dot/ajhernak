<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/spp.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
$tam = explode("/",$_POST['id']);
$tampil = $koneksi->cetak($tam[0], $tam[1]);
?>
<table class="table table-bordered table-striped">
<thead>
	<tr>
		<th>#</th>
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
$bulan = $koneksi->bulen($tmp['tanggal'], $tmp['id_murid']);
?>
	<tr>
		<td><?php echo "$no"; ?></td>
		<td><?php echo "$tmp[nama_murid]"; ?></td>
		<td><?php echo "$tmp[nama_kelas]"; ?></td>		
		<td><?php foreach($bulan as $bln){ echo "<li>$bln[bulanspp]@$bln[nominal]</li>"; } ?></td>
		<td><?php echo "Rp " . number_format($tmp['jml'],0,',','.'); ?></td>
	</tr>
<?php
$no++;
	}
}
?>
</tbody>
</table>
<input type="hidden" class="form-control" id="tgl" name="tgl" value="<?php echo "$tam[0]"; ?>">
<input type="hidden" class="form-control" id="aidi" name="aidi" value="<?php echo "$tam[1]"; ?>">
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
	var tgl = $("#tgl").val();
	var id = $("#aidi").val();
		$.ajax({
			url : "sppcrud.php",
			method : "POST",
			data : {"tgl":tgl, "id":id, "status":"hapus"},
			success: function(data){
				window.location = "spp.php"			
			}
		});
	})
}); 
</script>
	