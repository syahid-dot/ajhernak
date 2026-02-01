<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/ra_persentase_msia.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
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
<?php
$mapel = $koneksi->mengajarmapel($_GET['mpl']);
$kelas = $koneksi->mengajarkelas($_GET['kls']);//ra_persentase_msiamapel
?>
<img src="../admin/tmp/smk.jpg" width="110px" height="90px" style="position:absolute; margin-left:35px; padding-top:10px; display:block;"></br>
<table align="center" style="text-align:center;" width="100%">
	<tr>
		<td style="font-size:20px;"><b>SMK MATSARATUL HUDA</b></br>
		<b>PANEMPAN-PAMEKASAN</b></br>
		<b>Jalan Pondok Pesantren</b></br>
		</td>
	</tr>
	<tr>
		<td colspan="3"><hr style="border: 1px solid black;"/></br></td>
	</tr>
</table>
	<h4 style="text-align:center; margin-top:0.5cm;"><?php echo "Rekap Persentase Absensi Kelas $kelas[nama_kelas] Mapel $mapel[nama_mapel]"; ?></h4>
		<table border="1" width="100%">
			<thead>
				<tr>
					<th style="width:5%;">#</th>							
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
					$no=1;
					$total=0;
					$murid = $koneksi->mengajarmurid($_GET['mpl'], $_GET['kls']);
					$tgly = $koneksi->mengajartgl($_GET['mpl'], $_GET['kls']);//ra_persentase_msiamapel
					$hari = $koneksi->mengajarhari($_GET['mpl'], $_GET['kls']);//ra_persentase_msiamapel
					if (is_array($tgly) || is_object($tgly))
					{
						foreach($tgly as $tgle){
							$jum = $koneksi->mengajarjam($tgle['tgl_absen_mapel'], $_GET['mpl'], $_GET['kls']);//ra_persentase_msiamapel
							$total = $total + $jum['jml'];
						}
					}
					$total = isset($total) ? ($total) : '';	
					if (is_array($murid) || is_object($murid))
					{
					foreach($murid as $row){							
					?>
					<tr>
						<th><?php echo "$no"; ?></th>							  							  				 
						<th><?php echo "$row[nama_murid]"; ?></th>														
					<?php															
					$ck = $koneksi->mengajarmuridtotal($row['id_murid'], $_GET['mpl'], $_GET['kls']);							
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
						<td><?php echo "$hari[jml] Hari"; ?></td>
						<td><?php echo "$total Jam"; ?></td>
						<td><?php echo "$m%"; ?></td>				  						  
						<td><?php echo "$s%"; ?></td>				  						  
						<td><?php echo "$i%"; ?></td>							  						  
						<td><?php echo "$a%"; ?></td>							  						  
					<?php
						$no++;
						}
					}
					?>
				</tbody>								
			</table>
			Rumus : </br>
			Total M : Total Jam X 100 = Hasil%
	</br></br>
	<p align="right">Pamekasan,................</p>
	</br></br></br>
	<p align="right"><?php echo "$_SESSION[nama]"; ?></p>
</body>
</html>
<?php
}else{
	header("location:../index.php");
}
?>