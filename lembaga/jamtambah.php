<?php
session_start();
include_once('proses/jam.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
?>
<div class="row">
<?php
	$hari = $koneksi->jammax($_POST['hari']);	
	$noUrut = (int) substr($hari['maxKode'], 6, 6);
	$a = $noUrut;
	$b = $noUrut;	
for($i=1; $i<=$_POST['jum']; $i++){
	$a = $a + 1;
	$b = $b + 2;
	if($i%2){
?>
<section class="col-lg-6">
<div class="mb-3 row">
	<input type="text" value="jam ke <?php echo "$a"; ?>" class="nama" id="selectjam" style="background-color:beige; width:20%;" disabled>
	<input type="text" placeholder="Dari Jam" style="width:30%;" id="selectjam" class="jamnya">
	<input type="text" placeholder="Sampai Jam" style="width:30%;" id="selectjam" class="jamnya1">
</div>
</section>
<?php
	}else{
?>
<section class="col-lg-6">
<div class="mb-3 row">
	<input type="text" value="jam ke <?php echo "$a"; ?>" class="nama" id="selectjam" style="background-color:beige; width:20%;" disabled>
	<input type="text" placeholder="Dari Jam" style="width:30%;" id="selectjam" class="jamnya">
	<input type="text" placeholder="Sampai Jam" style="width:30%;" id="selectjam" class="jamnya1">
</div>
</section>
<?php
		}
	}
?>
<span id="notifjam" style="color:red;display:none;">Ada Jam Yang Belum Diisi atau ada format yang salah</span>
</div>

<script type="text/javascript">
$(document).ready(function(){
	$(".jamnya").mask("00:00");
	$(".jamnya1").mask("00:00");		
});
</script>
<?php
}else{
	header("location:../index.php");
}	
?>
