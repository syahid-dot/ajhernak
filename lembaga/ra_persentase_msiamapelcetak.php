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
$kelas = $koneksi->mengajarkelas($_GET['kls']);
$mapel = $koneksi->kelasmapel($_GET['kls']);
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
	<h4 style="text-align:center; margin-top:0.5cm;"><?php echo "Rekap Persentase Absensi Permapel Di Kelas $kelas[nama_kelas]"; ?></h4>
	<h4 style="text-align:center; margin-top:0.5cm;"><?php echo "TAHUN PELAJARAN $_SESSION[tapel] SEMESTER $_SESSION[sms] "; ?></h4>
		<table border="1" width="100%">
		<thead>
			<tr>
				<th style="width:5%;">No</th>							
				<th style="width:35%;">Mapel</th>
				<th style="width:10%;">Jumlah Murid</th>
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
				if (is_array($mapel) || is_object($mapel))
				{
				foreach($mapel as $row){
				$jdwl = $koneksi->mengajar($row['id_mapel'], $_GET['kls']);
				$tgl = $koneksi->mengajartgl($row['id_mapel'], $_GET['kls']);
				$hari = $koneksi->mengajarhari($row['id_mapel'], $_GET['kls']);
				$mrd = $koneksi->kelasmurid($_GET['kls']);//ra_persentase_msia
				if (is_array($tgl) || is_object($tgl))
				{
					foreach($tgl as $tgle){
						$jum = $koneksi->mengajarjam($tgle['tgl_absen_mapel'], $row['id_mapel'], $_GET['kls']);
						$total = $total + $jum['jml'];
					}
				}
				$m = isset($jdwl['m']) ? ($jdwl['m']) : '';
				$s = isset($jdwl['s']) ? ($jdwl['s']) : '';
				$i = isset($jdwl['i']) ? ($jdwl['i']) : '';
				$a = isset($jdwl['a']) ? ($jdwl['a']) : '';
				$jml = isset($mrd['mrd']) ? ($mrd['mrd']) : '';;
				$jml = $total * $jml;
				if((int)$m==0){
					$m = 0;
				}else{								
					$m = $m*100/ $jml;
					$m = round($m);
				}
				if((int)$s==0){
					$s = 0;
				}else{
					$s = $s*100/ $jml;
					$s = round($s);
				}
				if((int)$i==0){
					$i = 0;
				}else{
					$i = $i*100/ $jml;
					$i = round($i);
				}
				if((int)$a==0){
					$a = 0;
				}else{
					$a = $a*100/ $jml;
					$a = round($a);
				}
				?>
				<tr>
				  <td><?php echo "$no"; ?></td>							  							  				 
				  <td><?php echo "$row[nama_mapel]"; ?></td>
				  <td><?php echo "$mrd[mrd]"; ?></td>
				  <td><?php echo "$total Jam"; ?></td>
				  <td><?php echo "$hari[jml] Hari"; ?></td>
				  <td><?php echo "$m%"; ?></td>							  						  
				  <td><?php echo "$s%"; ?></td>							  						  
				  <td><?php echo "$i%"; ?></td>							  						  
				  <td><?php echo "$a%"; ?></td>							  						  
				</tr>
				<?php
				$total=0;
					$no++;
					}
				}
				?>
		</tbody>
		</table>
		Rumus : <br>
		Total Murid x Total Jam = n<br>
		n : Total M X 100 = Hasil%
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