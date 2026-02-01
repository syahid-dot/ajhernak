<?php
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/abs_perizinan.php');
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
?>
	<div class="col-sm-2">
		<input type="checkbox" name="murid[]" class="murid" value="<?php echo "$row[id_murid]"; ?>"><?php echo " $row[nama_murid] "; ?>
	</div>	
<?php
}
echo "</div>";
}
?>
	<span id="notifmrd" style="color:red;display:none;">Murid Belum Ada Yang Dipilih</span>
	<div class="mb-3 row">
		<label class="col-sm-2 col-form-label">Status</label>
		<div class="col-sm-10">
		<select class="form-control" id="status">
			<option value="">Pilih Status</option>
			<option value="s">S(sakit)</option>
			<option value="i">I(izin)</option>	
			<option value="d">D(dispen)</option>	
		</select>		
		</div>
	</div>
	<span id="notifsts" style="color:red;display:none;">Keterangan Belum Ada Yang Dipilih</span>
	<div class="mb-3 row">
		<label class="col-sm-2 col-form-label">Keterangan</label>
		<div class="col-sm-10">
			<textarea class="form-control" id="keterangan"></textarea>
		</div>
	</div>
	<span id="notifket" style="color:red;display:none;">Keterangan Belum Diisi</span>
	<div class="mb-3 row">
		<label class="col-sm-2 col-form-label">Dari Tanggal</label>
		<div class="col-sm-10">
			<input type="date" class="form-control" id="dari">
		</div>
	</div>
	<span id="notifdari" style="color:red;display:none;">Tanggal Belum Diisi</span>
	<div class="mb-3 row">
		<label class="col-sm-2 col-form-label">Sampai Tanggal</label>
		<div class="col-sm-10">
			<input type="date" class="form-control" id="sampai">
		</div>
	</div>
	<span id="notifsampai" style="color:red;display:none;">Tanggal Belum Diisi</span>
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