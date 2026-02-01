<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/abs_gurutm.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$tgl = date("Y-m-d");
$hr = date("w");
$hr = $hr+1;

$jml = $koneksi->jamjumedit($_POST['kls'], $_POST['mpl'], $tgl);
$jmlx = $koneksi->jamedit($_POST['kls'], $_POST['mpl'], $tgl);
$siswa = $koneksi->siswaedit($_POST['kls']);
?>
	<table class="table table-borderless" id="tampil">
	  <thead>
		<tr>
			<th class="headertbl" scope="col" rowspan="2">Nama</th>
			<th class="headertbl" scope="col" colspan="<?php echo "$jml[jml]"; ?>">Jam Ke</th>
			<th class="headertbl" scope="col" rowspan="2">Edit</th>
		</tr>
		<tr>
		<?php
		foreach($jmlx as $row){
		$jm = $row['nama_jam'];
		$jm = substr($jm,7,3);
		?>
			<th class="headertbl" scope="col"><?php echo "$jm"; ?></th>
		<?php
		}
		?>
		</tr>
	  </thead>
	  <tbody>
		<?php		
		foreach($siswa as $row){						
		?>
		<tr>
		  <td><?php echo "$row[nama_murid]"; ?></td>                                      
		<?php		
		foreach($jmlx as $jamku){
			$cek = $koneksi->jamckedit($row['id_murid'], $jamku['jamke'], $_POST['mpl'], $_POST['kls'], $tgl);
		?>
			<td><?php echo "$cek[ck]"; ?></td>
		<?php
		}
		?>
			<td><a href="#" class="edit" data-id="<?php echo "$cek[id_absen_mapel]";?>" title="edit"><i class="fa fa-edit"></i></a></td>
		</tr>
		<?php
		 }
		?>
	</table>
<script type="text/javascript">
$(document).ready(function() {
	$('.edit').click(function () {
		var rowid = $(this).data('id');
		$("#editku").modal("show");
		//menggunakan fungsi ajax untuk pengambilan data	
		$.ajax({
			type : 'post',
			url : 'absensieditget.php',
			data :  'rowid='+ rowid,
			success : function(data){
			$('.editabsen').html(data);//menampilkan data ke dalam modal
			}
		});
	 });
})
</script>	
<?php
}else{
	header("location:../index.php");
}
?>