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
	//ra_kelas
	public function kelas($guru){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT k.id_kelas, nama_kelas FROM kelas AS k JOIN menu_subkelas AS s ON k.id_kelas=s.id_kelas WHERE id_guru='$guru' ORDER BY nama_kelas ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}	
	public function kelasjam($kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT tgl_absen_mapel FROM absen_mapel WHERE id_kelas='$kelas' and done=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function kelashari($kelas){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT tgl_absen_mapel) AS jml FROM absen_mapel WHERE id_kelas='$kelas' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	public function kelasmurid($kelas){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(id_murid) AS mrd FROM murid WHERE id_kelas='$kelas' and ket=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	public function kelasmpl($tgl, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT id_mapel FROM absen_mapel WHERE tgl_absen_mapel='$tgl' and id_kelas='$kelas' and done=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function kelasjum($tgl, $mapel, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT jamke) AS jml FROM absen_mapel WHERE tgl_absen_mapel='$tgl' and id_mapel='$mapel' and id_kelas='$kelas' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	public function kelasck($kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT SUM(if(ck='m', 1,0)) AS m, SUM(if(ck='s', 1,0)) AS s, SUM(if(ck='i', 1,0)) AS i, SUM(if(ck='a', 1,0)) AS a FROM absen_mapel WHERE id_kelas='$kelas' and done=0 GROUP BY id_kelas");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	//ra_kelasmapel
	public function kelasmapel($kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT j.id_mapel, nama_mapel FROM jadwal AS j JOIN mapel AS m ON m.id_mapel=j.id_mapel WHERE id_kelas='$kelas' and done=0 ORDER BY nama_mapel");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function mengajarkelas($kelas){
		$query = mysqli_query($this->koneksi,"SELECT nama_kelas FROM kelas WHERE id_kelas='$kelas'");
		$row = mysqli_fetch_array($query);
		return @$row;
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
	public function mengajarjam($tgl, $mapel, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT jamke) AS jml FROM absen_mapel WHERE tgl_absen_mapel='$tgl' and id_mapel='$mapel' and id_kelas='$kelas' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}	
	//ra_kelasmapelmurid	
	public function mengajarmapel($mapel){
		$query = mysqli_query($this->koneksi,"SELECT nama_mapel FROM mapel WHERE id_mapel='$mapel'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	public function mengajarmuridbulan($mapel, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT b.id_bulan, nama_pan, bulan FROM absen_mapel AS a JOIN bulan AS b ON a.bulan=b.english WHERE id_mapel='$mapel' and id_kelas='$kelas' and done=0 ORDER BY id_bulan ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function mengajarmurid($mapel, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT id_murid, nama_murid FROM absen_mapel AS ab JOIN murid AS m ON m.id_murid=ab.id_siswa WHERE ab.id_mapel='$mapel' and ab.id_kelas='$kelas' and done=0 ORDER BY nama_murid");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function mengajarmuridcekbulan($bulan, $mapel, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT tgl_absen_mapel) AS jml, COUNT(DISTINCT jamke) AS jum FROM absen_mapel WHERE bulan='$bulan' and id_mapel='$mapel' and id_kelas='$kelas' and done=0");
		$row = mysqli_fetch_array($query);
		return @$row;
	}
	public function mengajarmuridtanggal($bulan, $mapel, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT tgl_absen_mapel FROM absen_mapel WHERE id_mapel='$mapel' and id_kelas='$kelas' and bulan='$bulan' and done=0 ORDER BY tgl_absen_mapel ASC");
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
	public function mengajarmuridjam($tgl, $mapel, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT nama_jam, jamke FROM absen_mapel AS a JOIN jam AS j ON a.jamke=j.id_jam WHERE id_mapel='$mapel' and id_kelas='$kelas' and tgl_absen_mapel='$tgl' and done=0 ORDER BY tgl_absen_mapel ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function mengajarmuridck($id, $jam, $tgl, $mapel, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT ck FROM absen_mapel WHERE id_siswa='$id' and jamke='$jam' and id_mapel='$mapel' and id_kelas='$kelas' and tgl_absen_mapel='$tgl' and done=0");
		$row = mysqli_fetch_array($query);
		return @$row;
	}
	public function mengajarmuridtotal($murid, $mapel, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT SUM(if(ck='m', 1,0)) AS m, SUM(if(ck='s', 1,0)) AS s, SUM(if(ck='i', 1,0)) AS i, SUM(if(ck='a', 1,0)) AS a FROM absen_mapel WHERE id_siswa='$murid' and id_mapel='$mapel' and id_kelas='$kelas' and done=0 GROUP BY id_siswa");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	//ra_bulan
	public function bulankelas($kelas){
		$query = mysqli_query($this->koneksi,"SELECT nama_kelas FROM kelas WHERE id_kelas='$kelas'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	public function bulan($kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT nama_pan, bulan FROM absen_mapel AS a JOIN bulan AS b ON a.bulan=b.english WHERE id_kelas='$kelas' and done=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	//ra_murid
	public function muridkelas($kelas){
		$query = mysqli_query($this->koneksi,"SELECT nama_kelas FROM kelas WHERE id_kelas='$kelas'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	public function murid($kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT id_murid, nama_murid FROM absen_mapel AS ab JOIN murid AS m ON m.id_murid=ab.id_siswa WHERE ab.id_kelas='$kelas' and done=0 ORDER BY nama_murid");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function muridbulan($kelas, $bulan){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT nama_pan, bulan FROM absen_mapel AS a JOIN bulan AS b ON a.bulan=b.english WHERE id_kelas='$kelas' and bulan='$bulan' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	public function muridcekbulan($bulan, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT tgl_absen_mapel) AS jml FROM absen_mapel WHERE bulan='$bulan' and id_kelas='$kelas' and done=0");
		$row = mysqli_fetch_array($query);
		return @$row;
	}
	public function muridtanggal($bulan, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT tgl_absen_mapel FROM absen_mapel WHERE id_kelas='$kelas' and bulan='$bulan' and done=0 ORDER BY tgl_absen_mapel ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}	
	public function muridck($id, $tgl){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT ck FROM absen_mapel WHERE id_siswa='$id' and tgl_absen_mapel='$tgl' and done=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function jam($tgl, $kelas){
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT jamke) AS jml FROM absen_mapel WHERE tgl_absen_mapel='$tgl' and id_kelas='$kelas' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	public function muridtotal($murid, $bulan){
		$query = mysqli_query($this->koneksi,"SELECT SUM(if(ck='m', 1,0)) AS m, SUM(if(ck='s', 1,0)) AS s, SUM(if(ck='i', 1,0)) AS i, SUM(if(ck='a', 1,0)) AS a FROM absen_mapel WHERE id_siswa='$murid' and bulan='$bulan' and done=0 GROUP BY id_siswa");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
}

?>