<?php 
session_start();
include_once('proses/murid.php');
$user = new database();
if(isset($_SESSION['admin']))
{
$tampil = $user->muridjumlah($_POST['kelas']);
?>
<table class="table table-bordered table-striped" id="datatabel">
<thead>
	<tr>
	  <th>#</th>
	  <th>Kelas</th>
	  <th>NIS</th>
	  <th>Nama Murid</th>
	  <th>Tetala</th>
	  <th>Alamat</th>
	  <th>Asal Sekolah</th>
	  <th>Action</th>
	</tr>
</thead>
<tbody>
<?php
$no=1;
if (is_array($tampil) || is_object($tampil))
{
foreach($tampil as $row){
?>
	<tr>
	  <td><?php echo $no; ?></td>
	  <td><?php echo "$row[nama_kelas]"; ?></td>
	  <td><?php echo "$row[nis]"; ?></td>
	  <td><?php echo "$row[nama_murid]"; ?></td>
	  <td><?php echo "$row[tempat],$row[tanggal]" ?></td>
	  <td><?php echo "$row[alamat_murid]"; ?></td>
	  <td><?php echo "$row[asal_sekolah]"; ?></td>
	  <td>
	  <a href="#edit" id="custId" data-toggle="modal" data-id="<?php echo "$row[id_murid]";?>" title="edit"><i class="fa fa-edit"></i></a></i>&nbsp; &nbsp;
	  <a href="#hapus" data-toggle="modal" data-id="<?php echo "$row[id_murid]";?>" title="hapus"><i class="fa fa-trash"></i></a>
	  </td>
	</tr>
<?php
$no++;
	}
}
?>
</tbody>
</table>
<?php
}
?>