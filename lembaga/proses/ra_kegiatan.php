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
	//ra_kegiatan
	public function kelas($guru){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT k.id_kelas, id_kegiatan, nama_kelas FROM kelas AS k JOIN menu_subkelas AS s ON k.id_kelas=s.id_kelas JOIN absen_kegiatan AS g ON g.id_kelas=k.id_kelas WHERE s.id_guru='$guru' ORDER BY nama_kelas ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function kegiatanck($kegiatan, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT SUM(if(ck='m', 1,0)) AS m, SUM(if(ck='s', 1,0)) AS s, SUM(if(ck='i', 1,0)) AS i, SUM(if(ck='a', 1,0)) AS a, k.id_kegiatan, nama_kegiatan FROM absen_kegiatan AS k JOIN kegiatan AS g ON g.id_kegiatan=k.id_kegiatan WHERE k.id_kegiatan='$kegiatan' and id_kelas='$kelas'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	public function kegiatanjum($kegiatan, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT id_murid) AS jml, COUNT(DISTINCT tanggal) AS jum FROM absen_kegiatan WHERE id_kegiatan='$kegiatan' and id_kelas='$kelas' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	public function kegiatan($kegiatan, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT nama_kegiatan, nama_kelas FROM absen_kegiatan AS a JOIN kegiatan AS g ON a.id_kegiatan=g.id_kegiatan JOIN kelas AS k ON k.id_kelas=a.id_kelas WHERE a.id_kegiatan='$kegiatan' and a.id_kelas='$kelas' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	public function murid($kegiatan, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT a.id_murid, nama_murid FROM absen_kegiatan AS a JOIN murid AS m ON a.id_murid=m.id_murid WHERE a.id_kegiatan='$kegiatan' and a.id_kelas='$kelas' and done=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function muridck($kegiatan, $kelas, $murid){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT SUM(if(ck='m', 1,0)) AS m, SUM(if(ck='s', 1,0)) AS s, SUM(if(ck='i', 1,0)) AS i, SUM(if(ck='a', 1,0)) AS a FROM absen_kegiatan WHERE id_kegiatan='$kegiatan' and id_kelas='$kelas' and id_murid='$murid'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	//ra_kegiatantanggal
	public function muridbulan($kelas, $kegiatan){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT nama_pan, bulan FROM absen_kegiatan AS a JOIN bulan AS b ON a.bulan=b.english WHERE id_kegiatan='$kegiatan' and id_kelas='$kelas' and done=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function muridcekbulan($bulan, $kegiatan, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT tanggal) AS jml FROM absen_kegiatan WHERE bulan='$bulan' and id_kegiatan='$kegiatan' and id_kelas='$kelas' and done=0");
		$row = mysqli_fetch_array($query);
		return @$row;
	}
	public function jumlah($kegiatan, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT tanggal) AS jml FROM absen_kegiatan WHERE id_kegiatan='$kegiatan' and id_kelas='$kelas' and done=0");
		$row = mysqli_fetch_array($query);
		return @$row;
	}
	public function muridtanggal($bulan, $kegiatan, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT tanggal FROM absen_kegiatan WHERE id_kegiatan='$kegiatan' and id_kelas='$kelas' and bulan='$bulan' and done=0 ORDER BY tanggal ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function tanggalck($id, $tgl){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT ck FROM absen_kegiatan WHERE id_murid='$id' and tanggal='$tgl' and done=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function muridtotal($murid, $kegiatan, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT SUM(if(ck='m', 1,0)) AS m, SUM(if(ck='s', 1,0)) AS s, SUM(if(ck='i', 1,0)) AS i, SUM(if(ck='a', 1,0)) AS a FROM absen_kegiatan WHERE id_murid='$murid' and id_kegiatan='$kegiatan' and id_kelas='$kelas' and done=0 GROUP BY id_murid");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	//ra_kegiatanku
	public function kelasku($guru){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT k.id_kelas, id_kegiatan, nama_kelas FROM kelas AS k JOIN absen_kegiatan AS a ON k.id_kelas=a.id_kelas WHERE a.id_guru='$guru' ORDER BY nama_kelas ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function kegiatanjumku($guru, $kegiatan, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT id_murid) AS jml, COUNT(DISTINCT tanggal) AS jum FROM absen_kegiatan WHERE id_guru='$guru' and id_kegiatan='$kegiatan' and id_kelas='$kelas' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	public function kegiatanckku($guru, $kegiatan, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT SUM(if(ck='m', 1,0)) AS m, SUM(if(ck='s', 1,0)) AS s, SUM(if(ck='i', 1,0)) AS i, SUM(if(ck='a', 1,0)) AS a, k.id_kegiatan, nama_kegiatan FROM absen_kegiatan AS k JOIN kegiatan AS g ON g.id_kegiatan=k.id_kegiatan WHERE id_guru='$guru' and k.id_kegiatan='$kegiatan' and id_kelas='$kelas'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	//ra_kegiatankutanggal
	public function muridbulanku($guru, $kelas, $kegiatan){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT nama_pan, bulan FROM absen_kegiatan AS a JOIN bulan AS b ON a.bulan=b.english WHERE id_guru='$guru' and id_kegiatan='$kegiatan' and id_kelas='$kelas' and done=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function muridcekbulanku($guru, $bulan, $kegiatan, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT tanggal) AS jml FROM absen_kegiatan WHERE id_guru='$guru' and bulan='$bulan' and id_kegiatan='$kegiatan' and id_kelas='$kelas' and done=0");
		$row = mysqli_fetch_array($query);
		return @$row;
	}
	public function jumlahku($guru, $kegiatan, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT tanggal) AS jml FROM absen_kegiatan WHERE id_guru='$guru' and id_kegiatan='$kegiatan' and id_kelas='$kelas' and done=0");
		$row = mysqli_fetch_array($query);
		return @$row;
	}
	public function muridtanggalku($guru, $bulan, $kegiatan, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT tanggal FROM absen_kegiatan WHERE id_guru='$guru' and id_kegiatan='$kegiatan' and id_kelas='$kelas' and bulan='$bulan' and done=0 ORDER BY tanggal ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function tanggalckku($guru, $id, $tgl){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT ck FROM absen_kegiatan WHERE id_guru='$guru' and id_murid='$id' and tanggal='$tgl' and done=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function muridtotalku($guru, $murid, $kegiatan, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT SUM(if(ck='m', 1,0)) AS m, SUM(if(ck='s', 1,0)) AS s, SUM(if(ck='i', 1,0)) AS i, SUM(if(ck='a', 1,0)) AS a FROM absen_kegiatan WHERE id_guru='$guru' and id_murid='$murid' and id_kegiatan='$kegiatan' and id_kelas='$kelas' and done=0 GROUP BY id_murid");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
}

?>