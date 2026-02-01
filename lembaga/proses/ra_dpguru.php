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
	public function kelas($guru){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT k.id_kelas, nama_kelas FROM kelas AS k JOIN menu_subkelas AS s ON k.id_kelas=s.id_kelas WHERE id_guru='$guru' ORDER BY nama_kelas ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function kelasjumlah($guru){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT id_kelas) AS jml FROM menu_subkelas WHERE id_guru='$guru'");
		$row = mysqli_fetch_array($query);		
		return @$row;
	}
	function jam($lembaga, $hari)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT jd.id_jam, nama_jam FROM jadwal AS jd JOIN jam AS j ON j.id_jam=jd.id_jam WHERE jd.id_lembaga='$lembaga' and jd.id_hari='$hari' ORDER BY nama_jam ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function jadwal($kelas, $jam)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT j.id_mapel, nama_mapel, nama_guru FROM jadwal AS j JOIN mapel AS m ON m.id_mapel=j.id_mapel JOIN guru AS g ON g.id_guru=j.id_guru WHERE id_kelas='$kelas' and id_jam='$jam'");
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
} 


?>