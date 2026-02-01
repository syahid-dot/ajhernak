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
	function jabatan($guru)
	{
		$query = mysqli_query($this->koneksi,"SELECT nama_jbt FROM jabatan AS j JOIN jabatan_guru AS jg on j.id_jbt=jg.id_jbt WHERE id_guru='$guru'");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function jadwal($guru, $hari)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT jd.id_mapel, jd.id_kelas, nama_mapel, nama_kelas FROM jadwal AS jd JOIN mapel AS m ON m.id_mapel=jd.id_mapel JOIN kelas AS k ON k.id_kelas=jd.id_kelas WHERE jd.id_guru='$guru' and jd.id_hari='$hari' and jd.done=0 ORDER BY id_jam ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function jamawal($guru, $kelas, $mapel, $hr){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT jam_awal, nama_jam FROM jadwal AS jd JOIN jam AS jm ON jm.id_jam=jd.id_jam WHERE jd.id_guru='$guru' and jd.id_kelas='$kelas' and jd.id_mapel='$mapel' and jd.id_hari='$hr' and jd.done=0 ORDER BY nama_jam ASC");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function jamakhir($guru, $kelas, $mapel, $hr){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT jam_akhir, nama_jam FROM jadwal AS jd JOIN jam AS jm ON jm.id_jam=jd.id_jam WHERE jd.id_guru='$guru' and jd.id_kelas='$kelas' and jd.id_mapel='$mapel' and jd.id_hari='$hr' and jd.done=0 ORDER BY nama_jam DESC");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function jummurid($kelas)
	{
		$query = mysqli_query($this->koneksi,"SELECT COUNT(id_murid) as jml FROM murid WHERE id_kelas='$kelas' and ket=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function jumabsen($kelas, $mapel, $tgl)
	{
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT id_siswa) as jum FROM absen_mapel WHERE id_kelas='$kelas' and id_mapel='$mapel' and tgl_absen_mapel='$tgl'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function kelas($lembaga)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_kelas, nama_kelas FROM kelas WHERE id_lembaga='$lembaga' and ket=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
} 


?>