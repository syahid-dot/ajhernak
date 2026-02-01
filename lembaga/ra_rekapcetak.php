<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/ra_rekap.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$tmp = explode("_", $_GET['id']);
$jumlah = $koneksi->jumlahhari($tmp[3]);
$tam = explode("-", $jumlah['tgl_absen_mapel']);
$jumHari = cal_days_in_month(CAL_GREGORIAN, $tmp[2], $tam[0]);
$murid = $koneksi->murid($tmp[0]);
$jmlmurid = $koneksi->jummurid($tmp[0]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Informasi Pendidikan</title>
<style type="text/css">
@page {
  size: portrait;
  width:21.5cm;
  height:33cm;
  margin-top:0cm;
  margin-bottom:0cm;
  margin-left: 1cm;
  margin-right: 2cm;
}
@media print
{    
    img
    {
        display: block !important;
		margin-top:0.7cm;
    }
	table
    {
		margin-top:0.8cm;
    }
}
</style>
</head>
<body>
	<table border="1">
	<thead>
		<tr>
			<th style="width:5%;" rowspan="2">No</th>
			<th style="width:20%;" rowspan="2">Nama</th>
			<th style="width:10%;" rowspan="2">Kelas</th>
			<th style="width:5%;">Bulan</th>
			<th style="width:60%;" colspan="<?php echo "$jumHari"; ?>"><?php echo "$tmp[3]"; ?></th>							
		</tr>
		<tr>
			<th>Tanggal</th>						
		<?php
		for($i=1; $i<=$jumHari; $i++){
		?>
			<th><?php echo "$i"; ?></th>
		<?php
		}
		?>
		</tr>
	</thead>
	<tbody>
	<?php
	$no=1;					
	foreach($murid as $row){					
	?>
		<tr>
			<td><?php echo "$no"; ?></td>							  
			<td><?php echo "$row[nama_murid]"; ?></td>							  
			<td><?php echo "$row[nama_kelas]"; ?></td>						  
			<td></td>
		<?php
		for($i=1; $i<=$jumHari; $i++){						
		if($i<=10){
			$tgl = $tam[0]."-0".$tmp[2]."-0".$i;
		}else{
			$tgl = $tam[0]."-".$tmp[2]."-".$i;
		}
		$ck = $koneksi->ck($row['id_murid'], $tgl);
		if(!is_null($ck)){
			echo "<td>";
				foreach($ck as $ckk){
					echo"$ckk[ck],";
				}
			echo "</td>";
		}else{
				if($no==1){
					echo "<td style='background-color:red;' rowspan='$jmlmurid[jml]'>L i b u r</td>";
				}
			}
		}
		?>
		</tr>					
	<?php
	$no++;						
	}
	?>
	</tbody>
	</table>
	<p align="right">Pamekasan,................</p>
	<br><br><br>
	<p align="right"><?php echo "$_SESSION[nama]"; ?></p>
</body>
</html>
<?php
}else{
	header("location:../index.php");
}
?>