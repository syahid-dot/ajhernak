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
	function hari()
	{
		$query = mysqli_query($this->koneksi,"SELECT * FROM hari");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function paging($lembaga)
	{
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT jd.id_jurusan) AS jml FROM jadwal AS jd JOIN jurusan AS j ON j.id_jurusan=jd.id_jurusan WHERE jd.id_lembaga='$lembaga' and done=0");
		$row = mysqli_fetch_array($query);		
		return @$row;
	}
	function jurusan($lembaga, $halaman_awal, $batas)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT jd.id_jurusan, nama_jurusan FROM jurusan AS ju JOIN jadwal AS jd ON ju.id_jurusan=jd.id_jurusan WHERE jd.id_lembaga='$lembaga' and done=0 limit $halaman_awal, $batas");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function jammax($hari)
	{
		$query = mysqli_query($this->koneksi,"SELECT max(nama_jam) as maxKode FROM jam WHERE id_hari='$hari' and ket=0");
		$row = mysqli_fetch_array($query);		
		return @$row;
	}
	function jadwalhari($jurusan)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT h.id_hari, nama_hari FROM hari AS h JOIN jadwal AS j ON j.id_hari=h.id_hari WHERE id_jurusan='$jurusan' and done=0 ORDER BY h.id_hari ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function jadwaljml($jurusan, $hari)
	{
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT id_kelas) AS jml FROM jadwal WHERE id_jurusan='$jurusan' and id_hari='$hari' and done=0");
		$row = mysqli_fetch_array($query);		
		return @$row;
	}
	function kelas($jurusan, $hari)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT j.id_kelas, nama_kelas FROM kelas AS k JOIN jadwal AS j ON j.id_kelas=k.id_kelas WHERE k.id_jurusan='$jurusan' and j.id_hari='$hari' and done=0 ORDER BY nama_kelas ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function jam($jurusan, $hari)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT j.id_jam, nama_jam FROM jam AS j JOIN jadwal AS jd ON j.id_jam=jd.id_jam WHERE jd.id_jurusan='$jurusan' and j.id_hari='$hari' and done=0 ORDER BY jd.id_jam ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function jadwalkelas($lembaga, $hari)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_kelas, id_jurusan, nama_kelas FROM kelas WHERE id_lembaga='$lembaga' and ket=0 and id_kelas NOT IN(SELECT id_kelas FROM jadwal WHERE id_hari='$hari' and done=0) ORDER BY nama_kelas ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function jadwaljam($hari)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_jam, nama_jam FROM jam WHERE id_hari='$hari' ORDER BY nama_jam ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function jadwalmapel($lembaga)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_mapel, nama_mapel FROM mapel WHERE id_lembaga='$lembaga' ORDER BY nama_mapel ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function jadwalguru($lembaga)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_guru, nama_guru, kode_guru FROM guru WHERE id_lembaga='$lembaga' ORDER BY nama_guru ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function tampil($kelas, $hari, $jam)
	{	
		$query = mysqli_query($this->koneksi,"SELECT jd.id_jadwal, jd.id_guru, jd.id_mapel FROM jadwal AS jd JOIN guru AS g ON g.id_guru=jd.id_guru JOIN mapel AS m ON m.id_mapel=jd.id_mapel WHERE jd.id_kelas='$kelas' and jd.id_hari='$hari' and jd.id_jam='$jam' and jd.done=0 GROUP BY jd.id_jam");
		$row = mysqli_fetch_array($query);		
		return @$row;
	}
	function simpan($hari, $kelas, $jurusan, $user, $lembaga, $jam, $mapel, $guru, $semester, $tapel)
	{			
		for($j=0; $j<count($jam); $j++){
			mysqli_query($this->koneksi,"INSERT INTO jadwal VALUES('0', '$user', '$lembaga', '$jurusan', '$kelas', '$hari', '$jam[$j]', '$mapel[$j]', '$guru[$j]', '$semester', '$tapel', '0')");
		}	
	}
	function edit($id)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_jadwal, nama_mapel, nama_guru, nama_kelas, nama_hari, nama_jam FROM jadwal AS jd JOIN kelas AS k ON k.id_kelas=jd.id_kelas JOIN mapel AS m ON m.id_mapel=jd.id_mapel JOIN guru AS g ON g.id_guru=jd.id_guru JOIN hari AS h ON jd.id_hari=h.id_hari JOIN jam AS j ON j.id_jam=jd.id_jam WHERE id_jadwal='$id'");
		$row = mysqli_fetch_array($query);		
		return @$row;	
	}
	function update($id, $user, $guru, $mapel)
	{			
		$query = mysqli_query($this->koneksi,"UPDATE jadwal SET id_guru='$user', id_mapel='$mapel', id_guru='$guru' WHERE id_jadwal='$id'");		
	}	
	function hapus($id)
	{			
		$query = mysqli_query($this->koneksi,"DELETE FROM jadwal WHERE id_jadwal='$id'");		
	}
	function tambahhari($id)
	{			
		$query = mysqli_query($this->koneksi,"SELECT nama_hari FROM hari WHERE id_hari='$id'");
		$row = mysqli_fetch_array($query);		
		return @$row;	
	}
	function tambahkelas($lembaga)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_jurusan, id_kelas, nama_kelas FROM kelas WHERE id_lembaga='$lembaga' and ket=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function tambahjam($kelas, $hari)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_jam, nama_jam FROM jam WHERE id_hari='$hari' and id_jam NOT IN(SELECT DISTINCT id_jam FROM jadwal WHERE id_hari='$hari' and id_kelas='$kelas')");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function tambahsimpan($hari, $kelas, $jurusan, $user, $lembaga, $jam, $mapel, $guru, $semester, $tapel)
	{			
		mysqli_query($this->koneksi,"INSERT INTO jadwal VALUES('0', '$user', '$lembaga', '$jurusan', '$kelas', '$hari', '$jam', '$mapel', '$guru', '$semester', '$tapel', '0')");
	}
}
?>