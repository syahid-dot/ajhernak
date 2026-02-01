<?php 
class database{
	var $host = "localhost";
	var $username = "root";
	var $password = "";
	var $database = "ajhernak";
	var $koneksi;

	function __construct(){
		$this->koneksi = mysqli_connect($this->host, $this->username, $this->password,$this->database);
	}
	
	function login($user,$pass)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_guru, id_lembaga FROM guru WHERE username='$user' AND password='$pass'");
		$data_user = $query->fetch_array();		
		$cek = isset($data_user['id_guru']) ? $data_user['id_guru'] : '';
		if($cek==true)
		{
			$tapel = mysqli_query($this->koneksi,"SELECT a.id_tapel, id_sms, nama_semester, nama_tapel FROM atur_tapel AS a JOIN tapel AS t ON a.id_tapel=t.id_tapel JOIN semester AS s ON s.id_semester=a.id_sms WHERE a.id_lembaga='$data_user[id_lembaga]' and aktif=1");
			$datatapel = $tapel->fetch_array();
			
			$_SESSION['idguru'] = $data_user['id_guru'];
			$_SESSION['idlem'] = $data_user['id_lembaga'];
			$_SESSION['idtapel'] = $datatapel['id_tapel'];
			$_SESSION['tapel'] = $datatapel['nama_tapel'];
			$_SESSION['idsms'] = $datatapel['id_sms'];
			$_SESSION['sms'] = $datatapel['nama_semester'];
			$_SESSION['is_login'] = TRUE;
			return TRUE;
		}
	}
	function url($url)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_guru, id_lembaga FROM guru WHERE url='$url'");
		$data_user = $query->fetch_array();		
		$cek = isset($data_user['id_guru']) ? $data_user['id_guru'] : '';
		if($cek==true)
		{
			$tapel = mysqli_query($this->koneksi,"SELECT a.id_tapel, id_sms, nama_semester, nama_tapel FROM atur_tapel AS a JOIN tapel AS t ON a.id_tapel=t.id_tapel JOIN semester AS s ON s.id_semester=a.id_sms WHERE a.id_lembaga='$data_user[id_lembaga]' and aktif=1");
			$datatapel = $tapel->fetch_array();
			
			$_SESSION['idguru'] = $data_user['id_guru'];
			$_SESSION['idlem'] = $data_user['id_lembaga'];
			$_SESSION['idtapel'] = $datatapel['id_tapel'];
			$_SESSION['tapel'] = $datatapel['nama_tapel'];
			$_SESSION['idsms'] = $datatapel['id_sms'];
			$_SESSION['sms'] = $datatapel['nama_semester'];
			$_SESSION['is_login'] = TRUE;
			return TRUE;
		}
	}
} 


?>