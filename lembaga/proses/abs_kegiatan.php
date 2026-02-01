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
	function kegiatan($lembaga)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_kegiatan, nama_kegiatan FROM kegiatan WHERE id_lembaga='$lembaga'");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;		
	}
	function kelas($kegiatan)
	{	
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT k.id_kelas, nama_kelas FROM kelas AS k JOIN kegiatanpes AS s ON k.id_kelas=s.id_kelas WHERE id_kegiatan='$kegiatan' ORDER BY nama_kelas ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;		
	}	
	function jummurid($kegiatan, $kelas)
	{	
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT id_murid) as jml FROM kegiatanpes WHERE id_kegiatan='$kegiatan' and id_kelas='$kelas'");
		$row = mysqli_fetch_array($query);			
		return @$row;		
	}
	function jumabsen($kegiatan, $kelas, $tgl)
	{	
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT id_murid) as jum FROM absen_kegiatan WHERE id_kegiatan='$kegiatan' and id_kelas='$kelas' and tanggal='$tgl'");
		$row = mysqli_fetch_array($query);			
		return @$row;		
	}
	function murid($kegiatan, $kelas)
	{
		$query = mysqli_query($this->koneksi,"SELECT m.id_murid, nama_murid FROM murid AS m JOIN kegiatanpes AS k ON m.id_murid=k.id_murid WHERE id_kegiatan='$kegiatan' and m.id_kelas='$kelas' and m.ket=0 ORDER BY m.id_murid ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function ck($kegiatan, $murid, $tgl)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_absen, ck FROM absen_kegiatan where id_kegiatan='$kegiatan' and id_murid=$murid and tanggal='$tgl'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function simpan($lembaga, $guru, $kegiatan, $kelas, $murid, $tgl, $ket, $bln, $sms, $tapel)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_absen FROM absen_kegiatan WHERE id_kegiatan='$kegiatan' and id_kelas='$kelas' and id_murid='$murid' and tanggal='$tgl'");
		$row = mysqli_fetch_array($query);
		if(is_null($row)){
			$query = mysqli_query($this->koneksi,"INSERT INTO absen_kegiatan VALUES ('0', '$lembaga', '$guru', '$kegiatan', '$kelas', '$murid', '$tgl', '$ket', '$bln', '$sms', '$tapel', '0')");
		}else{
			$query = mysqli_query($this->koneksi,"UPDATE absen_kegiatan SET ck='$ket' WHERE id_kegiatan='$kegiatan' and id_kelas='$kelas' and id_murid='$murid' and tanggal='$tgl'");
		}
	}
	function edit($id)
	{			
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT a.tanggal, ck, a.id_murid, a.id_kegiatan, a.id_kelas, nama_murid, nama_kegiatan, nama_kelas FROM absen_kegiatan AS a JOIN murid AS m ON m.id_murid=a.id_murid JOIN kegiatan AS g ON g.id_kegiatan=a.id_kegiatan JOIN kelas AS k ON a.id_kelas=k.id_kelas WHERE id_absen='$id'");
		$row = mysqli_fetch_array($query);
		$data=$row;
		return @$data;
	}
	function update($id, $ck)
	{
		$query = mysqli_query($this->koneksi,"UPDATE absen_kegiatan SET ck='$ck' WHERE id_absen='$id'");
	}
}

?>