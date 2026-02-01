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
    echo "<br'>$no. $row[nama_utama]<br>";
	$no++;
	    $detail = $user->aksesdetail($_SESSION['sekolah'], $row['id_menu'], $_POST['nama']);
    	if (is_array($detail) || is_object($detail)){
    	    $noo = 1;
    		foreach($detail as $rows){
    			echo "<span style='padding-left:8px;'>$noo. $rows[nama_submenu]</span>";
    			$noo++;
    		}
    		echo"<br>";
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