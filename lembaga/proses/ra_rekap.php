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
	function kelas($guru)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT k.id_kelas, nama_kelas FROM kelas AS k JOIN menu_subkelas AS s ON k.id_kelas=s.id_kelas WHERE id_guru='$guru' ORDER BY nama_kelas ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function bulan()
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT id_bulan, nama_pan, english FROM bulan AS b JOIN absen_mapel AS a ON b.english=a.bulan WHERE done=0 ORDER BY id_bulan DESC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function jumlahhari($bulan)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT tgl_absen_mapel FROM absen_mapel WHERE bulan='$bulan' and done=0");
		$row = mysqli_fetch_array($query);		
		return @$row;
	}
	public function murid($kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT id_murid, nama_murid, nama_kelas FROM murid AS m JOIN kelas AS k ON m.id_kelas=k.id_kelas WHERE m.id_kelas='$kelas' and m.ket=0 ORDER BY id_murid");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function ck($murid, $tgl)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT ck FROM absen_mapel WHERE id_siswa='$murid' and tgl_absen_mapel='$tgl'");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function jummurid($kelas)
	{
		$query = mysqli_query($this->koneksi,"SELECT COUNT(id_murid) AS jml FROM murid WHERE id_kelas='$kelas' and ket=0");
		$row = mysqli_fetch_array($query);		
		return @$row;
	}
	public function tampil($lembaga){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT SUM(if(ck='a', 1,0)) AS jumlah, id_siswa, nama_murid, nama_kelas FROM absen_mapel AS a JOIN murid AS m ON a.id_siswa=m.id_murid JOIN kelas AS k ON k.id_kelas=a.id_kelas WHERE a.id_lembaga='$lembaga' and done=0 GROUP BY id_siswa ORDER BY jumlah DESC LIMIT 0,20");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
}
?>