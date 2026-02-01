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
	function kelas($lembaga, $hr)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT j.id_kelas, k.nama_kelas FROM jadwal AS j JOIN kelas AS k ON j.id_kelas=k.id_kelas WHERE j.id_lembaga='$lembaga' and id_hari='$hr' and done=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function mapel($lembaga, $hr)
	{
		$query = mysqli_query($this->koneksi,"SELECT distinct mapel.id_mapel, nama_mapel FROM jadwal, mapel WHERE jadwal.id_mapel=mapel.id_mapel and jadwal.id_lembaga='$lembaga' and id_hari='$hr' and done=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function jam($kelas, $mapel, $hr)
	{
		$query = mysqli_query($this->koneksi,"SELECT distinct jd.id_jam, nama_jam FROM jadwal AS jd JOIN jam AS j ON jd.id_jam=j.id_jam WHERE jd.id_kelas='$kelas' and jd.id_hari='$hr' and jd.id_mapel='$mapel' and done=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function guru($kelas, $mapel, $hr)
	{
		$query = mysqli_query($this->koneksi,"SELECT distinct jd.id_guru, nama_guru FROM jadwal AS jd JOIN guru AS g ON g.id_guru=jd.id_guru WHERE jd.id_kelas='$kelas' and id_hari='$hr' and jd.id_mapel='$mapel' and done=0");
		$row = mysqli_fetch_array($query);		
		return @$row;
	}
	function ada($kelas, $mapel, $tanggal)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_guru, status FROM absen_mapel WHERE id_mapel='$mapel' and id_kelas='$kelas' and tgl_absen_mapel='$tanggal'");
		$row = mysqli_fetch_array($query);		
		return @$row;
	}
	function murid($kelas)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_murid, nama_murid FROM murid WHERE id_kelas='$kelas' and ket=0 ORDER BY id_murid ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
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
	function ck($mapel, $murid, $tgl)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_absen_mapel, ck, bukti FROM absen_mapel where id_mapel='$mapel' and id_siswa=$murid and tgl_absen_mapel='$tgl'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function izin($murid, $tgl)
	{
		$query = mysqli_query($this->koneksi,"SELECT statusx, keterangan FROM perizinan where id_murid=$murid and '$tgl' BETWEEN dari AND sampai;");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}	
	function simpan($lembaga, $guru, $murid, $jam, $mapel, $kelas, $ket, $tgl, $sms, $bln, $tapel, $st, $alasan)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_absen_mapel FROM absen_mapel WHERE id_siswa='$murid' and id_mapel='$mapel' and id_kelas='$kelas' and tgl_absen_mapel='$tgl'");
		$row = mysqli_fetch_array($query);
		if(is_null($row)){
			for($i=0; $i<count($jam); $i++){
				$query = mysqli_query($this->koneksi,"INSERT INTO absen_mapel VALUES ('0', '$lembaga', '$guru', '$murid', '$jam[$i]', '$mapel', '$kelas', '$ket', '$tgl', '$sms', '$bln', '$tapel', '', '$st', '$alasan', '0')");
			}
		}else{
			for($i=0; $i<count($jam); $i++){
				$query = mysqli_query($this->koneksi,"UPDATE absen_mapel SET ck='$ket' WHERE id_siswa='$murid' and id_mapel='$mapel' and id_kelas='$kelas' and tgl_absen_mapel='$tgl'");
			}
		}
	}
	function jamjumedit($kelas, $mapel, $tgl)
	{
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT jamke) AS jml FROM absen_mapel WHERE id_kelas='$kelas' and id_mapel='$mapel' and tgl_absen_mapel='$tgl'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function jamckedit($murid, $jam, $mapel, $kelas, $tgl)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_absen_mapel, ck FROM absen_mapel where id_siswa=$murid and jamke='$jam' and id_mapel='$mapel' and id_kelas='$kelas' and tgl_absen_mapel='$tgl'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}	
	function jamedit($kelas, $mapel, $tgl)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT jamke, nama_jam FROM absen_mapel AS a JOIN jam AS j ON a.jamke=j.id_jam WHERE id_kelas='$kelas' and id_mapel='$mapel' and tgl_absen_mapel='$tgl'");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function siswaedit($kelas)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_murid, nama_murid FROM murid where id_kelas=$kelas and murid.ket=0 ORDER BY id_murid ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function dataedit($id)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_siswa, nama_murid, am.id_mapel, nama_mapel, am.id_kelas, nama_kelas, tgl_absen_mapel FROM absen_mapel AS am JOIN murid AS m ON am.id_siswa=m.id_murid JOIN kelas AS k ON k.id_kelas=am.id_kelas JOIN mapel AS mp ON mp.id_mapel=am.id_mapel WHERE id_absen_mapel='$id'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function dataeditck($murid, $mapel, $kelas, $tgl)
	{
		$query = mysqli_query($this->koneksi,"SELECT jamke, ck, nama_jam FROM absen_mapel AS a JOIN jam AS j ON a.jamke=j.id_jam WHERE id_siswa='$murid' and id_mapel='$mapel' and id_kelas='$kelas' and tgl_absen_mapel='$tgl'");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function update($kelas, $mapel, $tanggal, $nama, $jam, $ck)
	{
	for($i=0; $i<count($jam); $i++){
		$query = mysqli_query($this->koneksi,"UPDATE absen_mapel SET ck='$ck[$i]' WHERE id_siswa='$nama' and jamke='$jam[$i]' and id_mapel='$mapel' and id_kelas='$kelas' and tgl_absen_mapel='$tanggal'");	
		}
	}
}
?>