<?php 
class database{
	var $host = "localhost";
	var $username = "absensi_smpm";
	var $password = "Db25GsHPgJ9CRmhFLcA4";
	var $database = "absensi_smpm";
	var $koneksi;

	function __construct(){
		$this->koneksi = mysqli_connect($this->host, $this->username, $this->password,$this->database);
	}
	function dashboard($guru)
	{
	$data[]="";
		$query = mysqli_query($this->koneksi,"SELECT nama_guru, nama_lembaga, nama_pendek FROM guru AS g JOIN lembaga AS l on l.id_lembaga=g.id_lembaga WHERE id_guru='$guru'");
		$data_user = $query->fetch_array();
		$_SESSION['pendek'] = $data_user['nama_pendek'];
		$_SESSION['nama'] = $data_user['nama_guru'];
		$data['lembaga'] = $data_user['nama_lembaga'];
		return $data;
	}	
} 


?>