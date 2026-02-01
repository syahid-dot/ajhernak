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