<?php 
session_start();
include_once('proses/spp.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$tmp = explode("-",$_POST['mrd']);
$uang = preg_replace("/[^0-9]/", "", $_POST['uang']);
$koneksi->uang($tmp[0], $uang, $_SESSION['idlem'], $_SESSION['idguru']);
$uang = $koneksi->nominaluang($tmp[0]);
?>
<label class="col-sm-2 col-form-label">Nominal</label>
<div class="col-sm-10">
  <input type="text" class="form-control" id="uang" value="<?php echo number_format("$uang[jumlah]", 2, ",", "."); ?>" readonly>
  <input type="hidden" class="form-control" id="uangnya" value="<?php echo "$uang[jumlah]"; ?>" readonly>
</div>
Atur Pembayaran<a href="#" data-toggle="modal" data-target="#atur">Atur</a>
<?php
}
?>
