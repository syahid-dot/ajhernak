<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/ra_persentase_msia.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$kelas = $koneksi->muridkelas($_GET['kls']);
$murid = $koneksi->murid($_GET['kls']);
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
	<h4 style="text-align:center; margin-top:0.5cm;"><?php echo "Rekap Persentase Absensi Kelas $kelas[nama_kelas]"; ?></h4>
		<table border="1" width="100%">
		<thead>
			<tr>
				<th style="width:5%;">No</th>							
				<th style="width:45%;">Nama Murid</th>
				<th style="width:10%;">Total Jam</th>
				<th style="width:10%;">Total Hari</th>
				<th style="width:5%;">M</th>
				<th style="width:5%;">S</th>
				<th style="width:5%;">I</th>
				<th style="width:5%;">A</th>
			</tr>					
		</thead>
		<tbody>
		<?php
		$no=1; $total=0;
		$hari = $koneksi->muridhari($_GET['kls']);
		$tgly = $koneksi->muridjam($_GET['kls']);
		if (is_array($tgly) || is_object($tgly))
		{
			foreach($tgly as $tgle){
				$jum = $koneksi->jam($tgle['tgl_absen_mapel'], $_GET['kls']);
				$total = $total + $jum['jml'];
			}
		}
		$total = isset($total) ? ($total) : '';
		if (is_array($murid) || is_object($murid))
		{
		foreach($murid as $row){													
		$ck = $koneksi->muridtotal($row['id_murid']);							
		$m = isset($ck['m']) ? ($ck['m']) : '';												
		$s = isset($ck['s']) ? ($ck['s']) : '';												
		$i = isset($ck['i']) ? ($ck['i']) : '';												
		$a = isset($ck['a']) ? ($ck['a']) : '';	
		if((int)$m==0){
			$m = 0;
		}else{								
			$m = $m/$total*100;
			$m = round($m);
		}
		if((int)$s==0){
			$s = 0;
		}else{
			$s = $s/$total*100;
			$s = round($s);
		}
		if((int)$i==0){
			$i = 0;
		}else{
			$i = $i/$total*100;
			$i = round($i);
		}
		if((int)$a==0){
			$a = 0;
		}else{
			$a = $a/$total*100;
			$a = round($a);
		}								
		?>
			<tr>
				<th><?php echo "$no"; ?></th>							  							  				 
				<th><?php echo "$row[nama_murid]"; ?></th>
				<td><?php echo "$total Jam"; ?></td>
				<td><?php echo "$hari[jml] Hari"; ?></td>
				<td><?php echo "$m%"; ?></td>
				<td><?php echo "$s%"; ?></td>
				<td><?php echo "$i%"; ?></td>
				<td><?php echo "$a%"; ?></td>
			</tr>
			<?php
			$no++;
				}
			}
			?>
		</tbody>								
	</table>
	Rumus : <br>
	Total M : Total Jam X 100 = hasil%<br>
	n : Total M X 100 = Hasil%<br>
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