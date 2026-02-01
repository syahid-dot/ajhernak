<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/ra_rekap.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$tmp = explode("_", $_GET['id']);
$jumlah = $koneksi->jumlahhari($tmp[2]);				
$tam = explode("-", $jumlah['tgl_absen_mapel']);
$jumHari = cal_days_in_month(CAL_GREGORIAN, $tmp[2], $tam[0]);
$murid = $koneksi->murid($tmp[0]);
$jmlmurid = $koneksi->jummurid($tmp[0]);
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=$tmp[3]_$tmp[1].xls");
?>
	<table border="1">
	<thead>
		<tr>
			<th style="width:5%;" rowspan="2">#</th>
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
<?php
}else{
	header("location:../index.php");
}
?>