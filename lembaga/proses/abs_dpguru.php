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
	function menu($lembaga, $guru)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT u.id_menu, icon, nama_utama, link FROM menuutama AS u JOIN menu_subdetail AS s on s.id_menu=u.id_menu WHERE id_lembaga='$lembaga' and id_guru='$guru'");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function menusub($menu, $lembaga, $guru)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT icon, nama_submenu, link, id_sub FROM menu_sub AS m JOIN menu_subdetail AS d ON m.id_submenu=d.id_sub WHERE d.id_menu='$menu' and id_lembaga='$lembaga' and id_guru='$guru'");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function menujml($menu, $lembaga, $guru)
	{
		$query = mysqli_query($this->koneksi,"SELECT COUNT(id_sub) AS jml FROM menu_subdetail WHERE id_menu='$menu'and id_lembaga='$lembaga' and id_guru='$guru'");
		$row = mysqli_fetch_array($query);		
		return @$row;
	}
	function hakx($url)
	{
		$query = mysqli_query($this->koneksi,"SELECT d.id_menu FROM menu_subdetail AS d JOIN menuutama AS m ON m.id_menu=d.id_menu WHERE link='$url'");
		$row = mysqli_fetch_array($query);		
		return @$row;
	}
	function haky($url)
	{
		$query = mysqli_query($this->koneksi,"SELECT d.id_sub, d.id_menu FROM menu_subdetail AS d JOIN menu_sub AS s ON d.id_sub=s.id_submenu WHERE link='$url' or link1='$url' or link2='$url' or link3='$url' or link4='$url' or link5='$url' or link6='$url' or link7='$url' or link8='$url'");
		$row = mysqli_fetch_array($query);		
		return @$row;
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
	function absen($guru, $tgl)
	{
		$query = mysqli_query($this->koneksi,"SELECT datang, pulang FROM absen_datangpulang WHERE id_guru='$guru' and tanggal='$tgl'");
		$row = mysqli_fetch_array($query);		
		return @$row;
	}
	function simpandguru($lembaga, $guru, $tgl, $bln, $datang, $sms, $tapel)
	{
		$query = mysqli_query($this->koneksi,"INSERT INTO absen_datangpulang VALUES ('0', '$lembaga', '$guru', '$tgl', '$bln', '$datang', '', '$sms', '$tapel', '0')");
	}
	function simpanpguru($guru, $tgl, $pulang)
	{
		$query = mysqli_query($this->koneksi,"UPDATE absen_datangpulang SET pulang='$pulang' WHERE id_guru='$guru' and tanggal='$tgl'");			
	}
	function bulan()
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT id_bulan, nama_pan, english FROM bulan AS b JOIN absen_datangpulang AS a ON b.english=a.bulan WHERE done=0 ORDER BY id_bulan");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function dpguru($bulan, $guru)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT tanggal, datang, pulang FROM absen_datangpulang WHERE id_guru='$guru' and bulan='$bulan' and done=0 ORDER BY tanggal DESC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function bulen($bulan)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT id_bulan, nama_pan, english FROM bulan AS b JOIN absen_datangpulang AS a ON b.english=a.bulan WHERE bulan='$bulan'");
		$row = mysqli_fetch_array($query);		
		return @$row;
	}
} 


?>