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
	//ra_mengajar
	public function mengajarjadwal($lembaga, $guru){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT j.id_kelas, nama_kelas, j.id_mapel, nama_mapel FROM jadwal AS j JOIN kelas AS k ON k.id_kelas=j.id_kelas JOIN mapel AS m ON m.id_mapel=j.id_mapel WHERE j.id_lembaga='$lembaga' and id_guru='$guru' and done=0 ORDER BY nama_kelas");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function mengajar($mapel, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT SUM(if(ck='m', 1,0)) AS m, SUM(if(ck='s', 1,0)) AS s, SUM(if(ck='i', 1,0)) AS i, SUM(if(ck='a', 1,0)) AS a FROM absen_mapel AS ab JOIN kelas AS k ON k.id_kelas=ab.id_kelas JOIN mapel AS m ON m.id_mapel=ab.id_mapel WHERE ab.id_mapel='$mapel' and ab.id_kelas='$kelas' and done=0 GROUP BY ab.id_mapel, ab.id_kelas");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	public function mengajartgl($mapel, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT tgl_absen_mapel FROM absen_mapel WHERE id_mapel='$mapel' and id_kelas='$kelas' and done=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function mengajarhari($mapel, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT tgl_absen_mapel) AS jml FROM absen_mapel WHERE id_mapel='$mapel' and id_kelas='$kelas' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	public function mengajarjummurid($kelas){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(id_murid) AS mrd FROM murid WHERE id_kelas='$kelas' and ket=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	public function mengajarjam($tgl, $mapel, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT jamke) AS jml FROM absen_mapel WHERE tgl_absen_mapel='$tgl' and id_mapel='$mapel' and id_kelas='$kelas' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	//ra_mengajarmurid
	public function mengajarmapel($mapel){
		$query = mysqli_query($this->koneksi,"SELECT nama_mapel FROM mapel WHERE id_mapel='$mapel'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	public function mengajarkelas($kelas){
		$query = mysqli_query($this->koneksi,"SELECT nama_kelas FROM kelas WHERE id_kelas='$kelas'");
		$row = mysqli_fetch_array($query);
		return @$row;
	}
	public function mengajarmuridbulan($mapel, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT nama_pan, bulan FROM absen_mapel AS a JOIN bulan AS b ON a.bulan=b.english WHERE id_mapel='$mapel' and id_kelas='$kelas' and done=0 ORDER BY id_bulan ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function mengajarmuridcekbulan($bulan, $mapel, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT jamke) AS jum FROM absen_mapel WHERE bulan='$bulan' and id_mapel='$mapel' and id_kelas='$kelas' and done=0 GROUP BY tgl_absen_mapel");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function mengajarmuridtanggal($bulan, $mapel, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT tgl_absen_mapel FROM absen_mapel WHERE id_mapel='$mapel' and id_kelas='$kelas' and bulan='$bulan' and done=0 ORDER BY tgl_absen_mapel ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function mengajarmuridjam($tgl, $mapel, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT nama_jam, jamke FROM absen_mapel AS a JOIN jam AS j ON a.jamke=j.id_jam WHERE id_mapel='$mapel' and id_kelas='$kelas' and tgl_absen_mapel='$tgl' and done=0 ORDER BY tgl_absen_mapel ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function mengajarmuridcektanggal($tgl, $mapel, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT jamke) AS jml FROM absen_mapel WHERE tgl_absen_mapel='$tgl' and id_mapel='$mapel' and id_kelas='$kelas' and done=0");
		$row = mysqli_fetch_array($query);
		return @$row;
	}
	public function mengajarmurid($mapel, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT id_murid, nama_murid FROM absen_mapel AS ab JOIN murid AS m ON m.id_murid=ab.id_siswa WHERE ab.id_mapel='$mapel' and ab.id_kelas='$kelas' and done=0 ORDER BY nama_murid");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function mengajarmuridck($id, $jam, $tgl, $mapel){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT ck FROM absen_mapel WHERE id_siswa='$id' and jamke='$jam' and id_mapel='$mapel' and tgl_absen_mapel='$tgl' and done=0");
		$row = mysqli_fetch_array($query);
		return @$row;
	}
	public function mengajarmuridtotal($murid, $mapel){
		$query = mysqli_query($this->koneksi,"SELECT SUM(if(ck='m', 1,0)) AS m, SUM(if(ck='s', 1,0)) AS s, SUM(if(ck='i', 1,0)) AS i, SUM(if(ck='a', 1,0)) AS a FROM absen_mapel WHERE id_siswa='$murid' and id_mapel='$mapel' and done=0 GROUP BY id_siswa");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	//ra_mengajarku
	function bulan()
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT id_bulan, nama_pan, english FROM bulan AS b JOIN absen_mapel AS a ON b.english=a.bulan WHERE done=0 ORDER BY id_bulan");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function bulen($bulan)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT id_bulan, nama_pan, english FROM bulan AS b JOIN absen_mapel AS a ON b.english=a.bulan WHERE bulan='$bulan'");
		$row = mysqli_fetch_array($query);		
		return @$row;
	}
	function mengajarku($bulan, $guru)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT tgl_absen_mapel FROM absen_mapel WHERE id_guru='$guru' and bulan='$bulan' and done=0 ORDER BY tgl_absen_mapel DESC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function jamjum($tanggal, $guru)
	{
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT jamke) AS jml FROM absen_mapel WHERE id_guru='$guru' and tgl_absen_mapel='$tanggal'");
		$row = mysqli_fetch_array($query);		
		return @$row;
	}
	function jam($tanggal, $guru)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT a.id_mapel, a.id_kelas, status, keterangan, nama_mapel, nama_kelas, nama_jam FROM absen_mapel AS a JOIN mapel AS m on a.id_mapel=m.id_mapel JOIN kelas AS k ON k.id_kelas=a.id_kelas JOIN jam AS j ON a.jamke=j.id_jam WHERE a.id_guru='$guru' and tgl_absen_mapel='$tanggal' ORDER BY nama_jam ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	//ra_mengajarkelas
	function kelas($guru)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT k.id_kelas, nama_kelas FROM kelas AS k JOIN menu_subkelas AS s ON k.id_kelas=s.id_kelas WHERE id_guru='$guru' ORDER BY nama_kelas ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function mengajarkelas1($bulan, $kelas)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT tgl_absen_mapel FROM absen_mapel WHERE id_kelas='$kelas' and bulan='$bulan' and done=0 ORDER BY tgl_absen_mapel ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function jamjum1($tanggal, $kelas)
	{
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT jamke) AS jml FROM absen_mapel WHERE id_kelas='$kelas' and tgl_absen_mapel='$tanggal'");
		$row = mysqli_fetch_array($query);		
		return @$row;
	}
	function jam1($tanggal, $kelas)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT a.status, keterangan, nama_mapel, nama_guru, nama_jam FROM absen_mapel AS a JOIN mapel AS m on a.id_mapel=m.id_mapel JOIN guru AS g ON g.id_guru=a.id_guru JOIN jam AS j ON a.jamke=j.id_jam WHERE a.id_kelas='$kelas' and tgl_absen_mapel='$tanggal' ORDER BY nama_jam ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
}

?>