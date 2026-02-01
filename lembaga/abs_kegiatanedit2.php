<?php
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/abs_kegiatan.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$murid = $koneksi->murid($_POST['kgt'], $_POST['kls']);
?>
<input type="hidden" id="kelas" value="<?php echo "$_POST[kls]"; ?>">
<input type="hidden" id="kegiatan" value="<?php echo "$_POST[kgt]"; ?>">
	<table class="table table-bordered table-striped" id="tampil">
	  <thead>
		<tr>
			<th class="headertbl" scope="col">Nama</th>
			<th class="headertbl" scope="col">Ket</th>
			<th class="headertbl" scope="col">Edit</th>			
	  </thead>
	  <tbody>
		<?php		
		foreach($murid as $row){						
		$cek = $koneksi->ck($_POST['kgt'], $row['id_murid'], $_POST['tgl']);
		?>
		<tr>
		  <td><?php echo "$row[nama_murid]"; ?></td>		  
		  <td><?php echo "$cek[ck]"; ?></td>		  
		  <td><a href="#" class="edit" data-id="<?php echo "$cek[id_absen]";?>" title="edit"><i class="fa fa-edit"></i></a></td>		  
		</tr>
		<?php
		 }
		?>
	</body>
	</table>
<script type="text/javascript">
$(document).ready(function() {
	$('.edit').click(function () {
		var rowid = $(this).data('id');
		$("#editku").modal("show");
		//menggunakan fungsi ajax untuk pengambilan data	
		$.ajax({
			type : 'post',
			url : 'abs_kegiataneditget.php',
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