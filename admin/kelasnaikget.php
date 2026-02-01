<?php 
session_start();
include_once('proses/kelas.php');
$user = new database();
if(isset($_SESSION['admin']))
{
$murid = $user->muridget($_POST['id']);
}
?>
Pilih Semua <input type="checkbox" id="pilih">
<span id="notifmurid" style="color:red;display:none;">Murid Belum Di pilih</span>
<table class="table table-bordered table-striped" id="datatabel">
	<thead>
		<tr>
		  <th>#</th>
		  <th>centang</th>
		  <th>Nama</th>
		</tr>
	</thead>
	<tbody>
	<?php
	$no=1;
	if (is_array($murid) || is_object($murid))
	{
	foreach($murid as $row){
	?>
		<tr>
		  <td><?php echo $no; ?></td>
		  <td><input type="checkbox" class="datamurid" value="<?php echo "$row[id_murid]"; ?>"></td>
		  <td><?php echo "$row[nama_murid]"; ?></td>
		</tr>
	<?php
	$no++;
		}
	}
	?>
	</tbody>
</table>
<script type="text/javascript">
$("#pilih").click(function() {
  if (!$(this).prop("checked")) {
    $(".datamurid").prop("checked", false);
  }else{
    $(".datamurid").prop("checked", true);
  }
});
</script>