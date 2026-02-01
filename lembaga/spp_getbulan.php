<?php 
session_start();
include_once('proses/spp.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$tmp = explode("-",$_POST['mrd']);
$bulan = $koneksi->bulan($tmp[0], $_SESSION['idtapel']);
foreach($bulan as $row){
if($row['nama_pan']=="Kosong"){
	echo "Data Bulan Tidak Ada Dalam Semester Ini";
}else{
?>
  <input type="checkbox" value="<?php echo "$row[nama_pan]"; ?>" class="bulan"><?php echo " $row[nama_pan]"; ?>
<?php
	}
}
?>
<script type="text/javascript">
$(".bulan").click(function(){
	var uang = $("#uangnya").val();
	if(uang==""){
		uang=0;
	}
	var n = $("input:checked").length;
	var total = parseInt(n) * parseInt(uang);
	let formatRupiah = total.toLocaleString("id-ID", { style: "currency", currency: "IDR" });
	$("#total").html("<span>Total : Rp." + formatRupiah + "</span>");
	$("#totalnya").val(total);
});
</script>
<?php
}
?>