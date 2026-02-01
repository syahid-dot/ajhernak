<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/ra_kelas.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
if($_GET['exp']=='kelas'){
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Rekap Kelas.xls");
$kelas = $koneksi->kelas($_SESSION['idguru']);
?>
<h4 style="text-align:center; margin-top:0.5cm;">REKAP ABSENSI KELAS</h4>
<h4 style="text-align:center;"><?php echo "TAHUN PELAJARAN $_SESSION[tapel] SEMESTER $_SESSION[sms] "; ?></h4>
	<table border="1" width="100%">
		<thead>
			<tr>
				<th style="width:5%;">No</th>							
				<th style="width:15%;">Kelas</th>
				<th style="width:10%;">Jumlah Murid</th>
				<th style="width:10%;">Total Jam</th>
				<th style="width:10%;">Total Hari</th>
				<th style="width:5%;">M</th>
				<th style="width:5%;">S</th>
				<th style="width:5%;">I</th>
				<th style="width:5%;">A</th>
				<th style="width:10%;">%</th>
			</tr>
		</thead>
		<tbody>
				<?php
				$no=1;
				$total=0;
				if (is_array($kelas) || is_object($kelas))
				{
				foreach($kelas as $row){
				$jam = $koneksi->kelasjam($row['id_kelas']);
				$hari = $koneksi->kelashari($row['id_kelas']);
				$mrd = $koneksi->kelasmurid($row['id_kelas']);
				if (is_array($jam) || is_object($jam))
				{						
					foreach($jam as $jm){
					$mpl = $koneksi->kelasmpl($jm['tgl_absen_mapel'], $row['id_kelas']);
						if (is_array($mpl) || is_object($mpl))
						{
							foreach($mpl as $mpl){
							$jum = $koneksi->kelasjum($jm['tgl_absen_mapel'], $mpl['id_mapel'], $row['id_kelas']);
							$total = $total + $jum['jml'];
							}
						}
					}
				}					
				$ck = $koneksi->kelasck($row['id_kelas']);
				$m = isset($ck['m']) ? ($ck['m']) : '';
				$s = isset($ck['s']) ? ($ck['s']) : '';
				$i = isset($ck['i']) ? ($ck['i']) : '';
				$a = isset($ck['a']) ? ($ck['a']) : '';
				$m = (int)$m;
				$jml = isset($mrd['mrd']) ? ($mrd['mrd']) : '';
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
				  <td><?php echo "$total Jam"; ?></td>
				  <td><?php echo "$hari[jml]"; ?></td>
				  <td><?php echo "$m"; ?></td>							  						  
				  <td><?php echo "$s"; ?></td>							  						  
				  <td><?php echo "$i"; ?></td>							  						  
				  <td><?php echo "$a"; ?></td>							  						  
				  <td><?php echo "$persen%"; ?></td>					  						  				  
				</tr>
				<?php
					$no++;
					$total=0;
					}
				}
				?>
		</tbody>
		</table>
		Rumus :<br>
		Total Murid x Total Jam = n<br>
		n : Total M X 100 = Hasil%<br>
	<p align="right">Pamekasan,................</p>
	<p align="right"><br><br><br><?php echo "$_SESSION[nama]"; ?></p>
<?php
}
else if($_GET['exp']=='murid'){
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Rekap Kelas(Murid).xls");
$kelas = $koneksi->muridkelas($_GET['kls']);
$bulan = $koneksi->muridbulan($_GET['kls'], $_GET['bln']);
$murid = $koneksi->murid($_GET['kls']);
$cekbulan = $koneksi->muridcekbulan($bulan['bulan'], $_GET['kls']);
$x = $cekbulan['jml'];
?>
	<h4 style="text-align:center; margin-top:0.5cm;"><?php echo "Rekap Perbulan Absensi Kelas $kelas[nama_kelas]"; ?></h4>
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
	Rumus : <br>
	Total M : Total Jam X 100 = hasil%
	<p align="right">Pamekasan,................</p>		
	<p></p>		
	<p></p>		
	<p></p>		
	<p align="right"><br><br><br><?php echo "$_SESSION[nama]"; ?></p>
<?php
	}
	else if($_GET['exp']=='mapel'){
	header("Content-type: application/vnd-ms-excel");
	header("Content-Disposition: attachment; filename=Rekap Kelas(Mapel).xls");
	$kelas = $koneksi->mengajarkelas($_GET['kls']);
	$mapel = $koneksi->kelasmapel($_GET['kls']);
?>
	<h4 style="text-align:center; margin-top:0.5cm;"><?php echo "Rekap Absensi Permapel Di Kelas $kelas[nama_kelas]"; ?></h4>
	<h4 style="text-align:center; margin-top:0.5cm;"><?php echo "TAHUN PELAJARAN $_SESSION[tapel] SEMESTER $_SESSION[sms] "; ?></h4>
	<table border="1" width="100%">
		<thead>
			<tr>
				<th style="width:5%;">No</th>							
				<th style="width:25%;">Mapel</th>
				<th style="width:10%;">Jumlah Murid</th>
				<th style="width:10%;">Total Jam</th>
				<th style="width:10%;">Total Hari</th>
				<th style="width:5%;">M</th>
				<th style="width:5%;">S</th>
				<th style="width:5%;">I</th>
				<th style="width:5%;">A</th>
				<th style="width:10%;">%</th>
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
				$mrd = $koneksi->kelasmurid($_GET['kls']);//ra_kelas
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
				$m = (int)$m;
				$jml = isset($mrd['mrd']) ? ($mrd['mrd']) : '';;
				//$ttl = (int)$s + (int)$i + (int)$a;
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
				  <td><?php echo "$row[nama_mapel]"; ?></td>
				  <td><?php echo "$mrd[mrd]"; ?></td>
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
				}
				?>
		</tbody>
		</table>
		Rumus : <br>
		Total Murid x Total Jam = n<br>
		n : Total M X 100 = Hasil%<br>
		<p align="right">Pamekasan,................</p>		
		<p></p>		
		<p></p>		
		<p></p>		
		<p align="right"><br><br><br><?php echo "$_SESSION[nama]"; ?></p>
<?php
	}else{
	header("Content-type: application/vnd-ms-excel");
	header("Content-Disposition: attachment; filename=Rekap Kelas(Mapel-Murid).xls");
	$mapel = $koneksi->mengajarmapel($_GET['mpl']);
	$kelas = $koneksi->mengajarkelas($_GET['kls']);
?>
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
		Rumus : <br>
		Total M : Total Jam X 100 = Hasil%<br>
		<p align="right">Pamekasan,................</p>
		<br><br><br>
		<p align="right"><?php echo "$_SESSION[nama]"; ?></p>

<?php
	}
}else{
	header("location:../index.php");
}
?>