<?php
session_start();
include_once('proses/jadwal.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
?>
<div class="row">
<?php
	$jam = $koneksi->jadwaljam($_POST['hari']);
	$mapel = $koneksi->jadwalmapel($_SESSION['idlem']);
	$guru = $koneksi->jadwalguru($_SESSION['idlem']);
if (is_array($jam) || is_object($jam))
{
$no=1;
	foreach($jam as $jm){
?>
<section class="col-lg-2">
	<div class="mb-3 row">
		<div class="col-sm-12">
			<input type="hidden" class="jamx" value="<?php echo "$jm[id_jam]"; ?>">
			<?php echo "$jm[nama_jam]"; ?>				
		</div>
	</div>
</section>
<section class="col-lg-5">
	<div class="mb-3 row">
		<div class="col-sm-12">
		<select class="form-control mapel" id="mapel<?php echo "$no"; ?>">
			<option value="">Pilih Mapel</option>					
		<?php
			foreach($mapel as $mpl){
				echo "<option value='$mpl[id_mapel]'>$mpl[nama_mapel]</option>";
			}
		?>
		</select>		
		</div>
	</div>
</section>
<section class="col-lg-5">
	<div class="mb-3 row">
		<div class="col-sm-12">
		<select class="form-control guru" id="guru<?php echo "$no"; ?>">
			<option value="">Pilih Guru</option>					
		<?php
			foreach($guru as $gr){
				echo "<option value='$gr[id_guru]'>$gr[nama_guru]</option>";
			}
		?>
		</select>		
		</div>
	</div>
</section>
<?php
$no++;
	}
}
?>
<span id="notifjam" style="color:red;display:none;">Data Mapel Atau Guru Kosong</span>
</div>
<script type="text/javascript">
$("#mapel1").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Mapel"
});
$("#mapel2").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Mapel"
});
$("#mapel3").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Mapel"
});
$("#mapel4").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Mapel"
});
$("#mapel5").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Mapel"
});
$("#mapel6").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Mapel"
});
$("#mapel7").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Mapel"
});
$("#mapel8").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Mapel"
});
$("#mapel9").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Mapel"
});
$("#guru1").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Guru"
});
$("#guru2").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Guru"
});
$("#guru3").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Guru"
});
$("#guru4").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Guru"
});
$("#guru5").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Guru"
});
$("#guru6").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Guru"
});
$("#guru7").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Guru"
});
$("#guru8").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Guru"
});
$("#guru9").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Guru"
});
</script>
<?php
}else{
	header("location:../index.php");
}	
?>
