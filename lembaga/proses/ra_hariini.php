<?php 
class database{
	var $host = "localhost";
	var $username = "absensi_smpm";
	var $password = "Db25GsHPgJ9CRmhFLcA4";
	var $database = "absensi_smpm";
	var $koneksi;
	
	//__construct dijalankan automatis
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
	public function hariini($lembaga, $guru, $tgl){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT id_siswa, am.id_kelas, nama_kelas, COUNT(DISTINCT jamke) AS jam, SUM(if(ck='m', 1,0)) AS m, SUM(if(ck='s', 1,0)) AS s, SUM(if(ck='i', 1,0)) AS i, SUM(if(ck='a', 1,0)) AS a FROM absen_mapel AS am JOIN kelas AS k ON am.id_kelas=k.id_kelas JOIN menu_subkelas AS s ON k.id_kelas=s.id_kelas WHERE am.id_lembaga='$lembaga' and s.id_guru='$guru' and tgl_absen_mapel='$tgl' and done=0 GROUP BY am.id_kelas");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function hariinijumlah($kelas, $tgl){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT id_siswa) AS jum FROM absen_mapel WHERE id_kelas='$kelas' and tgl_absen_mapel='$tgl' and ck!='m'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	public function hariinihari($lembaga, $hr){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT nama_jam) AS jml FROM jam WHERE id_lembaga='$lembaga' and id_hari='$hr'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	public function hariinijam($lembaga, $hr){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT id_jam, nama_jam FROM jam WHERE id_lembaga='$lembaga' and id_hari='$hr'");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function hariinimurid($lembaga, $tgl, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT id_murid, nama_murid, nama_kelas FROM absen_mapel AS a JOIN kelas AS k ON k.id_kelas=a.id_kelas JOIN murid AS m ON m.id_murid=a.id_siswa WHERE a.id_lembaga='$lembaga' and a.id_kelas='$kelas' and tgl_absen_mapel='$tgl' and done=0 ORDER BY nama_kelas ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function hariinitampil($murid, $tgl, $jam){
		$query = mysqli_query($this->koneksi,"SELECT ck FROM absen_mapel WHERE id_siswa='$murid' and jamke='$jam' and tgl_absen_mapel='$tgl' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
}

?>