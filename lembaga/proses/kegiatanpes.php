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
	function tampil($lembaga)
	{	
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT COUNT(id_murid) AS jml, g.id_kegiatan, g.id_kelas, nama_kegiatan, nama_kelas FROM kegiatanpes AS g JOIN kegiatan AS k ON g.id_kegiatan=k.id_kegiatan JOIN kelas AS l ON g.id_kelas=l.id_kelas WHERE g.id_lembaga='$lembaga' and l.ket=0 GROUP BY g.id_kegiatan, g.id_kelas");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;		
	}
	function murid($kelas)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_murid, nama_murid FROM murid WHERE id_kelas='$kelas'");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;		
	}
	function cek($lembaga, $kegiatan, $kelas)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_kp FROM kegiatanpes WHERE id_lembaga='$lembaga' and id_kegiatan='$kegiatan' and id_kelas='$kelas'");
		$row = mysqli_fetch_array($query);
		$data=$row;
		return @$data;		
	}
	function simpan($lembaga, $kegiatan, $kelas, $murid)
	{			
		for($i=0; $i<count($murid); $i++){
			mysqli_query($this->koneksi,"INSERT INTO kegiatanpes VALUES('0', '$lembaga', '$kegiatan', '$kelas', '$murid[$i]')");
		}
	}
	function cekmurid($kegiatan, $kelas, $murid)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_kp FROM kegiatanpes WHERE id_kegiatan='$kegiatan' and id_kelas='$kelas' and id_murid='$murid'");
		$row = mysqli_fetch_array($query);
		$data=$row;
		return @$data;		
	}		
	function datahapus($kegiatan, $kelas)
	{			
		$query = mysqli_query($this->koneksi,"SELECT g.id_kegiatan, g.id_kelas, nama_kegiatan, nama_kelas FROM kegiatanpes AS g JOIN kegiatan AS k ON k.id_kegiatan=g.id_kegiatan JOIN kelas AS l ON l.id_kelas=g.id_kelas WHERE g.id_kegiatan='$kegiatan' and g.id_kelas='$kelas'");
		$row = mysqli_fetch_array($query);
		$data=$row;
		return @$data;
	}	
	function hapus($kegiatan, $kelas)
	{			
		mysqli_query($this->koneksi,"DELETE FROM kegiatanpes WHERE id_kegiatan='$kegiatan' and id_kelas='$kelas'");			
	}
	function kelas($guru)
	{	
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT k.id_kelas, nama_kelas FROM kelas AS k JOIN menu_subkelas AS s ON k.id_kelas=s.id_kelas WHERE id_guru='$guru' ORDER BY nama_kelas ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;		
	}
	function kegiatan($lembaga)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_kegiatan, nama_kegiatan FROM kegiatan WHERE id_lembaga='$lembaga'");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;		
	}
	function lihat($kegiatan, $kelas)
	{			
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT g.id_kegiatan, g.id_kelas, nama_kegiatan, nama_kelas FROM kegiatanpes AS g JOIN kegiatan AS k ON g.id_kegiatan=k.id_kegiatan JOIN kelas AS l ON g.id_kelas=l.id_kelas WHERE g.id_kegiatan='$kegiatan' and g.id_kelas='$kelas'");
		$row = mysqli_fetch_array($query);
		$data=$row;
		return @$data;
	}
	function lihatmurid($kelas)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_kp, nama_murid FROM kegiatanpes AS k JOIN murid AS m ON k.id_murid=m.id_murid WHERE k.id_kelas='$kelas'");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;		
	}
	function hapuslihat($id)
	{			
		mysqli_query($this->koneksi,"DELETE FROM kegiatanpes WHERE id_kp='$id'");
	}
	function lihattambah($kegiatan, $kelas)
	{	
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT id_murid, nama_murid FROM murid WHERE id_kelas='$kelas' and id_murid NOT IN(SELECT id_murid FROM kegiatanpes WHERE id_kegiatan='$kegiatan' and id_kelas='$kelas')");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;		
	}
	function lihatsimpan($lembaga, $kegiatan, $kelas, $murid)
	{			
		for($i=0; $i<count($murid); $i++){
			mysqli_query($this->koneksi,"INSERT INTO kegiatanpes VALUES('', '$lembaga', '$kegiatan', '$kelas', '$murid[$i]')");
		}
	}
}

?>