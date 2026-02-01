<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/ra_kelas.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$kelas = $koneksi->muridkelas($_GET['kls']);
$bulan = $koneksi->muridbulan($_GET['kls'], $_GET['bln']);
$murid = $koneksi->murid($_GET['kls']);
$cekbulan = $koneksi->muridcekbulan($bulan['bulan'], $_GET['kls']);
$x = $cekbulan['jml'];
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
<h3 style="text-align:center; margin-top:0.5cm;"><?php echo "Rekap Perbulan Absensi Kelas $kelas[nama_kelas]"; ?></h3>
	<table border="1" width="100%">
		<thead>
			<tr>
				<th rowspan="2">No</th>						
				<th rowspan="2">Nama</th>	
				<th>Bulan</th>
				<th colspan="<?php echo "$x"; ?>"><?php echo "$bulan[nama_pan]"; ?></th>						
				<th colspan="2">Total</th>
				<th colspan="5">Rekap</th>
			</tr>											
			<tr>
				<th>Tanggal</th>
			<?php
			$no=0; $tglx = [];
			$tanggal = $koneksi->muridtanggal($bulan['bulan'], $_GET['kls']);
			foreach($tanggal as $row){
			$tglx[$no] = $row['tgl_absen_mapel'];
			$date = explode("-", $row['tgl_absen_mapel']);
			?>
				<th><?php echo "$date[2]"; ?></th>
			<?php
				$no++;
			}						
			?>
				<th>Jam</th>
				<th>Hari</th>
				<th>M</th>
				<th>S</th>
				<th>I</th>
				<th>A</th>
				<th>%</th>
			</tr>					
		</thead>
		<tbody>
				<?php
				$noz=1;													
				if (is_array($murid) || is_object($murid))
				{
				foreach($murid as $row){							
				?>
				<tr>
					<th><?php echo "$noz"; ?></th>							  							  				 
					<th><?php echo "$row[nama_murid]"; ?></th>
					<td></td>
					<?php
					$y=0; $total=0;
					for($j=0; $j<count($tglx); $j++){
					echo "<td>";
						$ckx = $koneksi->muridck($row['id_murid'], $tglx[$j]);
							foreach($ckx as $ckk){
								echo "$ckk[ck],";
							}
						$jum = $koneksi->jam($tglx[$j], $_GET['kls']);
						$total = $total + $jum['jml'];
					$y = isset($total) ? ($total) : '';
					echo "</td>";
					}
					$ck = $koneksi->muridtotal($row['id_murid'], $bulan['bulan']);							
					$m = isset($ck['m']) ? ($ck['m']) : '';												
					$s = isset($ck['s']) ? ($ck['s']) : '';												
					$i = isset($ck['i']) ? ($ck['i']) : '';												
					$a = isset($ck['a']) ? ($ck['a']) : '';	
					$m = (int)$m;
					if($m==0){
						$persen = 0;
					}else{
						$persen = $m/(int)$y* 100;
						$persen = round($persen);
					}
					?>								
					<td><?php echo "$y"; ?></td>
					<td><?php echo "$x"; ?></td>
					<td><?php echo "$m"; ?></td>
					<td><?php echo "$s"; ?></td>
					<td><?php echo "$i"; ?></td>
					<td><?php echo "$a"; ?></td>
					<td><?php echo "$persen%"; ?></td>
				<?php
				$noz++;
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