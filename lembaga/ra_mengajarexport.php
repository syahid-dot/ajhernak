<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/ra_mengajar.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
if($_GET['exp']=='murid'){
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Rekap Mengajarku(Persentase Murid Mapel).xls");
$mapel = $koneksi->mengajarmapel($_GET['mpl']);
$kelas = $koneksi->mengajarkelas($_GET['kls']);
?>
	<h3 style="font-style:center;"><?php echo "Lampiran Rekap Absensi Kelas $kelas[nama_kelas] Mapel $mapel[nama_mapel]"; ?></h3>
	<table border="1">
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
		$x=0;
			$cekbulan = $koneksi->mengajarmuridcekbulan($row['bulan'], $_GET['mpl'], $_GET['kls']);
			$bln[$no] = $row['bulan'];
		foreach($cekbulan as $cek){
			$x = $x + $cek['jum'];
		}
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
			$ckx = $koneksi->mengajarmuridck($row['id_murid'], $rows['jamke'], $tglx[$nox], $_GET['mpl']);
			?>
				<td><?php echo "$ckx[ck]"; ?></td>
			<?php
				}
			$nox++;
			}
			$ck = $koneksi->mengajarmuridtotal($row['id_murid'], $_GET['mpl']);							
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
	</br></br>
	<p align="right">Pamekasan,................</p>
	<br><br><br>
	<p align="right"><?php echo "$_SESSION[nama]"; ?></p>
<?php
}
else{
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Rekap Mengajarku(Persentase Mapel).xls");
$jadwal = $koneksi->mengajarjadwal($_SESSION['idlem'], $_SESSION['idguru']);
?>
		<h3 style="font-style:center;">Rekap Mengajarku(Persentase Mapel)</h3>
		<table border="1">
			<thead>
				<tr>
					<th style="width:5%;">No</th>							
					<th style="width:10%;">Kelas</th>
					<th style="width:10%;">Jumlah Murid</th>
					<th style="width:20%;">Mapel</th>
					<th style="width:10%;">Total Jam</th>
					<th style="width:10%;">Total Hari</th>
					<th style="width:5%;">M</th>
					<th style="width:5%;">S</th>
					<th style="width:5%;">I</th>
					<th style="width:5%;">A</th>
					<th style="width:5%;">%</th>
				</tr>
			</thead>
			<tbody>
					<?php
					$no=1;
					$total=0;
					if (is_array($jadwal) || is_object($jadwal))
					{
					foreach($jadwal as $row){
					$jdwl = $koneksi->mengajar($row['id_mapel'], $row['id_kelas']);
					$tgl = $koneksi->mengajartgl($row['id_mapel'], $row['id_kelas']);
					$hari = $koneksi->mengajarhari($row['id_mapel'], $row['id_kelas']);
					$mrd = $koneksi->mengajarjummurid($row['id_kelas']);
					if (is_array($tgl) || is_object($tgl))
					{
						foreach($tgl as $tgle){
							$jam = $koneksi->mengajarjam($tgle['tgl_absen_mapel'], $row['id_mapel'], $row['id_kelas']);
							$total = $total + $jam['jml'];
						}
					}
					$m = isset($jdwl['m']) ? ($jdwl['m']) : '';
					$s = isset($jdwl['s']) ? ($jdwl['s']) : '';
					$i = isset($jdwl['i']) ? ($jdwl['i']) : '';
					$a = isset($jdwl['a']) ? ($jdwl['a']) : '';
					$m = (int)$m;
					$jml = isset($mrd['mrd']) ? ($mrd['mrd']) : '';;
					$ttl = (int)$s + (int)$i + (int)$a;
					if($m==0){
						$persen = 0;
					}else{
						$jml = $total * $jml;
						$persen = $m*100/ $jml;
						$persen = round($persen);
					}
					?>
					<tr>
					  <td><?php echo "$no"; ?></td>							  							  				 
					  <td><?php echo "$row[nama_kelas]"; ?></td>						  
					  <td><?php echo "$mrd[mrd]"; ?></td>
					  <td><?php echo "$row[nama_mapel]"; ?></td>
					  <td><?php echo "$total Jam"; ?></td>
					  <td><?php echo "$hari[jml] Hari"; ?></td>
					  <td><?php echo "$m"; ?></td>					  						  
					  <td><?php echo "$s"; ?></td>					  						  
					  <td><?php echo "$i"; ?></td>							  						  
					  <td><?php echo "$a"; ?></td>							  						  
					  <td><?php echo "$persen%"; ?></td>					  						  
					</tr>
					<?php
					$total=0;
						$no++;
						}
					}else{
						echo "<h4>Tidak Ada Mapel Yang Dipegang</h4>";
					}
					?>
			</tbody>
		</table>
		<p>Rumus :</p>
		<p>Total Murid x Total Jam = n</p>
		<p>n : Total M X 100 = Hasil%</p>
		</br></br>
		<p align="right">Pamekasan,................</p>
		<br><br><br>
		<p align="right"><?php echo "$_SESSION[nama]"; ?></p>
<?php
	}
}else{
	header("location:../index.php");
}
?>