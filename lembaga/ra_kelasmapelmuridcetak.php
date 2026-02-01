<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/ra_kelas.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$mapel = $koneksi->mengajarmapel($_GET['mpl']);
$kelas = $koneksi->mengajarkelas($_GET['kls']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Informasi Pendidikan</title>
<style type="text/css">
@page {
  size: landscape;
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
	<h4 style="text-align:center; margin-top:0.5cm;"><?php echo "Rekap Absensi Kelas $kelas[nama_kelas] Mapel $mapel[nama_mapel]"; ?></h4>
	<table border="1" width="100%">
		<thead>
			<tr>
				<th rowspan="3">No</th>						
				<th rowspan="3">Nama</th>	
				<th>Bulan</th>
			<?php
			$bulan = $koneksi->mengajarmuridbulan($_GET['mpl'], $_GET['kls']);
			$murid = $koneksi->mengajarmurid($_GET['mpl'], $_GET['kls']);
			$no=0; $bln = [];
			if (is_array($bulan) || is_object($bulan))
			{
				foreach($bulan as $row){
					$cekbulan = $koneksi->mengajarmuridcekbulan($row['bulan'], $_GET['mpl'], $_GET['kls']);
					$bln[$no] = $row['bulan'];
				$x = $cekbulan['jml'] * $cekbulan['jum'];
				?>
					<th colspan="<?php echo "$x"; ?>"><?php echo "$row[nama_pan]"; ?></th>
			<?php
				$no++;
				}
			}
			?>
				<th rowspan="2" colspan="6">Rekap</th>
			</tr>											
			<tr>
				<th>Tanggal</th>
			<?php
			$no=0; $tglx = [];
			for($i=0; $i<count($bln); $i++){
				$tanggal = $koneksi->mengajarmuridtanggal($bln[$i], $_GET['mpl'], $_GET['kls']);
				foreach($tanggal as $row){
				$tglx[$no] = $row['tgl_absen_mapel'];
				$date = explode("-", $row['tgl_absen_mapel']);
				$cektanggal = $koneksi->mengajarmuridcektanggal($row['tgl_absen_mapel'], $_GET['mpl'], $_GET['kls']);							
			?>
				<th colspan="<?php echo "$cektanggal[jml]"; ?>"><?php echo "$date[2]"; ?></th>
			<?php
				$no++;
				}						
			}
			?>							
			</tr>
			<tr>
				<th>Jam</th>
			<?php
			$no=0;
			for($i=0; $i<count($tglx); $i++){						
				$jam = $koneksi->mengajarmuridjam($tglx[$no], $_GET['mpl'], $_GET['kls']);
				foreach($jam as $row){
				$y = substr($row['nama_jam'],7,3);						
			?>
				<th><?php echo "$y"; ?></th>
			<?php
				}
			$no++;
			}
			?>						
				<th>Total Jam</th>
				<th>M</th>
				<th>S</th>
				<th>I</th>
				<th>A</th>
				<th>%</th>														
			</tr>
		</thead>
		<tbody>
				<?php
				$no=1;
				$total=0;
				$tgly = $koneksi->mengajartgl($_GET['mpl'], $_GET['kls']);
				if (is_array($tgly) || is_object($tgly))
				{
					foreach($tgly as $tgle){
						$jum = $koneksi->mengajarjam($tgle['tgl_absen_mapel'], $_GET['mpl'], $_GET['kls']);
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
					<td></td>
				<?php
				$nox=0;
				for($i=0; $i<count($tglx); $i++){						
				$jam = $koneksi->mengajarmuridjam($tglx[$nox], $_GET['mpl'], $_GET['kls']);
				foreach($jam as $rows){
				$ckx = $koneksi->mengajarmuridck($row['id_murid'], $rows['jamke'], $tglx[$nox], $_GET['mpl'], $_GET['kls']);
				?>
					<td><?php echo "$ckx[ck]"; ?></td>
				<?php
					}
				$nox++;
				}
				$ck = $koneksi->mengajarmuridtotal($row['id_murid'], $_GET['mpl'], $_GET['kls']);							
				$m = isset($ck['m']) ? ($ck['m']) : '';												
				$s = isset($ck['s']) ? ($ck['s']) : '';												
				$i = isset($ck['i']) ? ($ck['i']) : '';												
				$a = isset($ck['a']) ? ($ck['a']) : '';	
				$m = (int)$m;
				if($m==0){
					$persen = 0;
				}else{
					$persen = $m/(int)$total* 100;
					$persen = round($persen);
				}							
				?>
					<td><?php echo "$total"; ?></td>
					<td><?php echo "$m"; ?></td>				  						  
					<td><?php echo "$s"; ?></td>				  						  
					<td><?php echo "$i"; ?></td>							  						  
					<td><?php echo "$a"; ?></td>							  						  
					<td><?php echo "$persen%"; ?></td>
				<?php
					$no++;
					}
				}
				?>
			</tbody>								
		</table>		
		<p>Rumus :</p>
		<p>Total M : Total Jam X 100 = hasil%</p>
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