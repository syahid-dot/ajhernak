<?php
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/kegiatanpes.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$murid = $koneksi->murid($_POST['kls']);
if (is_array($murid) || is_object($murid))
{
?>
<div class="mb-3 row">
	<label class="col-sm-2 col-form-label">Murid</label>
	<div class="col-sm-10">
		<input type="checkbox" name="semua" id="semua">Pilih Semua
	</div>
</div>
<div class="mb-3 row">
<?php
foreach($murid as $row){
	$cek = $koneksi->cekmurid($_POST['kgt'], $_POST['kls'], $row['id_murid']);
if(is_null($cek)){
?>
	<div class="col-sm-2">
		<input type="checkbox" name="murid[]" class="murid" value="<?php echo "$row[id_murid]"; ?>"><?php echo " $row[nama_murid] "; ?>
	</div>
<?php
}else{
?>
	<div class="col-sm-2">
		<input type="checkbox" name="murid[]" class="murid" value="<?php echo "$row[id_murid]"; ?>" checked><?php echo " $row[nama_murid] "; ?>
	</div>
<?php
	}
}
echo "</div>";
}
?><span id="notifmrd" style="color:red;display:none;">Murid Belum Ada Yang Dipilih</span>

<script type="text/javascript">
$("#semua").change(function() {
	if (this.checked) {
		$(".murid").each(function() {
			this.checked=true;
		});
	} else {
		$(".murid").each(function() {
			this.checked=false;
		});
	}
});
</script>
<?php
}else{
	header("location:../index.php");
}
?>