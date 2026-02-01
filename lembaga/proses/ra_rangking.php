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
	function kelas($lembaga)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_kelas, nama_kelas FROM kelas WHERE id_lembaga='$lembaga' and ket=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function rangking($lembaga, $kelas, $ket){
		if($kelas!=0){
			$query = mysqli_query($this->koneksi,"SELECT DISTINCT SUM(if(ck='$ket', 1,0)) AS jumlah, id_siswa, nama_murid, nama_kelas FROM absen_mapel AS a JOIN murid AS m ON a.id_siswa=m.id_murid JOIN kelas AS k ON k.id_kelas=a.id_kelas WHERE a.id_kelas='$kelas' and done=0 GROUP BY id_siswa ORDER BY jumlah DESC LIMIT 0,20");
			while($row = mysqli_fetch_array($query)){
				$data[]=$row;
			}
			return @$data;
		}else{
			$query = mysqli_query($this->koneksi,"SELECT DISTINCT SUM(if(ck='$ket', 1,0)) AS jumlah, id_siswa, nama_murid, nama_kelas FROM absen_mapel AS a JOIN murid AS m ON a.id_siswa=m.id_murid JOIN kelas AS k ON k.id_kelas=a.id_kelas WHERE a.id_lembaga='$lembaga' and done=0 GROUP BY id_siswa ORDER BY jumlah DESC LIMIT 0,20");
			while($row = mysqli_fetch_array($query)){
				$data[]=$row;
			}
			return @$data;
		}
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