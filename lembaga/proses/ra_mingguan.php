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
	public function batas($lembaga){
		$query = mysqli_query($this->koneksi,"SELECT jam, hari FROM absen_batas WHERE id_lembaga='$lembaga'");
		$row = mysqli_fetch_array($query);
		$data=$row;
		return @$data;
	}
	public function tampil($lembaga, $guru, $awal, $akhir){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT SUM(if(ck!='m', 1,0)) AS alpha, id_siswa, a.id_kelas, nama_murid, nama_kelas FROM absen_mapel AS a JOIN murid AS m ON a.id_siswa=m.id_murid JOIN kelas AS k ON k.id_kelas=a.id_kelas JOIN menu_subkelas AS s ON k.id_kelas=s.id_kelas WHERE a.id_lembaga='$lembaga' and s.id_guru='$guru' and tgl_absen_mapel BETWEEN '$awal' and '$akhir' and done=0 GROUP BY id_siswa ORDER BY alpha DESC LIMIT 0,100");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function jam($id, $awal, $akhir){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(jamke) AS jml FROM absen_mapel WHERE id_siswa='$id' and tgl_absen_mapel BETWEEN '$awal' and '$akhir' and done=0 GROUP BY id_siswa");
		$row = mysqli_fetch_array($query);
		$data=$row;
		return @$data;
	}
	public function hari($id, $awal, $akhir){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT tgl_absen_mapel) AS jum FROM absen_mapel WHERE id_siswa='$id' and ck!='m' and tgl_absen_mapel BETWEEN '$awal' and '$akhir' and done=0 GROUP BY id_siswa");
		$row = mysqli_fetch_array($query);
		$data=$row;
		return @$data;
	}
	public function simpan($lembaga, $bj, $bh){
		$query = mysqli_query($this->koneksi,"UPDATE absen_batas SET jam='$bj', hari='$bh' WHERE id_lembaga='$lembaga'");
	}
	public function murid($id){
		$query = mysqli_query($this->koneksi,"SELECT nama_murid FROM murid WHERE id_murid='$id'");
		$row = mysqli_fetch_array($query);
		$data=$row;
		return @$data;
	}
	public function mapel($id, $awal, $akhir){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT a.id_mapel, nama_mapel FROM absen_mapel AS a JOIN mapel AS m ON a.id_mapel=m.id_mapel WHERE id_siswa='$id' and tgl_absen_mapel BETWEEN '$awal' and '$akhir' and ck!='m' and done=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function muridjum($id, $mapel, $awal, $akhir){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT tgl_absen_mapel) AS jml FROM absen_mapel WHERE id_siswa='$id' and id_mapel='$mapel' and tgl_absen_mapel BETWEEN '$awal' and '$akhir' and ck!='m' and done=0");
		$row = mysqli_fetch_array($query);
		return @$row;
	}
	public function muridtotal($id, $mapel, $awal, $akhir){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT SUM(if(ck!='m', 1,0)) AS tm,  SUM(if(ck='s', 1,0)) AS s, SUM(if(ck='i', 1,0)) AS i, SUM(if(ck='a', 1,0)) AS a FROM absen_mapel AS a JOIN murid AS m ON a.id_siswa=m.id_murid JOIN kelas AS k ON k.id_kelas=a.id_kelas WHERE id_siswa='$id' and id_mapel='$mapel' and tgl_absen_mapel BETWEEN '$awal' and '$akhir' and done=0 GROUP BY id_siswa");
		$row = mysqli_fetch_array($query);
		return @$row;
	}
	public function muridtanggal($id, $mapel, $awal, $akhir){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT tgl_absen_mapel FROM absen_mapel WHERE id_siswa='$id' and id_mapel='$mapel' and tgl_absen_mapel BETWEEN '$awal' and '$akhir' and ck!='m' and done=0 ORDER BY tgl_absen_mapel ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function muridck($id, $mapel, $tgl){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT ck FROM absen_mapel WHERE id_siswa='$id' and id_mapel='$mapel' and tgl_absen_mapel='$tgl' and done=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
}

?>