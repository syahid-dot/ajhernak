<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/ra_persentase_msia.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
if($_GET['exp']=='kelas'){
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Rekap Persentase Kelas.xls");
$kelas = $koneksi->kelas($_SESSION['idguru']);
?>
<h4 style="text-align:center; margin-top:0.5cm;">REKAP PERSENTASE ABSENSI KELAS</h4>
<h4 style="text-align:center; margin-top:0.5cm;"><?php echo "TAHUN PELAJARAN $_SESSION[tapel] SEMESTER $_SESSION[sms] "; ?></h4>
	<table border="1" width="100%">
		<thead>
			<tr>
				<th style="width:5%;">No</th>							
				<th style="width:20%;">Kelas</th>
				<th style="width:15%;">Jumlah Murid</th>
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
				  <td><?php echo "$row[nama_kelas]"; ?></td>						  
				  <td><?php echo "$mrd[mrd]"; ?></td>
				  <td><?php echo "$total Jam"; ?></td>
				  <td><?php echo "$hari[jml]"; ?></td>
				  <td><?php echo "$m%"; ?></td>							  						  
				  <td><?php echo "$s%"; ?></td>							  						  
				  <td><?php echo "$i%"; ?></td>							  						  
				  <td><?php echo "$a%"; ?></td>							  						  				  
				</tr>
				<?php
					$no++;
					$total=0;
					}
			}
				?>
		</tbody>
		</table>
		Rumus : <br>
		Total Murid x Total Jam = n<br>
		n : Total M X 100 = Hasil%<br>
	<p align="right">Pamekasan,................</p>
	<p align="right"><br><br><br><?php echo "$_SESSION[nama]"; ?></p>
<?php
}
else if($_GET['exp']=='murid'){
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Rekap Persentase Kelas(Murid).xls");
$kelas = $koneksi->muridkelas($_GET['kls']);
$murid = $koneksi->murid($_GET['kls']);
?>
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
		<p></p>		
		<p></p>		
		<p></p>		
		<p align="right"><br><br><br><?php echo "$_SESSION[nama]"; ?></p>
<?php
	}
	else if($_GET['exp']=='mapel'){
	header("Content-type: application/vnd-ms-excel");
	header("Content-Disposition: attachment; filename=Rekap Persentase Kelas(Mapel).xls");
	$kelas = $koneksi->mengajarkelas($_GET['kls']);
	$mapel = $koneksi->kelasmapel($_GET['kls']);
?>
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
		n : Total M X 100 = Hasil%<br>
		<p align="right">Pamekasan,................</p>		
		<p></p>		
		<p></p>		
		<p></p>		
		<p align="right"><br><br><br><?php echo "$_SESSION[nama]"; ?></p>
<?php
	}else{
	header("Content-type: application/vnd-ms-excel");
	header("Content-Disposition: attachment; filename=Rekap Persentase Kelas(Mapel-Murid).xls");
	$mapel = $koneksi->mengajarmapel($_GET['mpl']);
	$kelas = $koneksi->mengajarkelas($_GET['kls']);//ra_persentase_msiamapel
?>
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