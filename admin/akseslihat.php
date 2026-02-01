<?php
session_start();
include_once('proses/akses.php');
$user = new database();
if(isset($_SESSION['admin']))
{
$akses = $user->akseslihat($_SESSION['sekolah'], $_POST['nama']);
?>
<div class="mb-3 row">
<?php
$no = 1;
if (is_array($akses) || is_object($akses)){
foreach($akses as $row){
	$detail = $user->aksesdetail($_SESSION['sekolah'], $row['id_menu'], $_POST['nama']);
	if (is_array($detail) || is_object($detail)){
		foreach($detail as $rows){
			echo "$no. $rows[nama_submenu], ";
		$no++;
		}
	}else{
		echo "$no. $row[nama_utama], ";
	$no++;
	}
}
}
?>		
</div>
<?php
}else{
	header("location:index.php");
}
?>