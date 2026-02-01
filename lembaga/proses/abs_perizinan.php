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
		$query = mysqli_query($this->koneksi,"SELECT id_perizinan, statusx, keterangan, dari, sampai, nama_murid, nama_kelas FROM perizinan AS p JOIN murid AS m ON p.id_murid=m.id_murid JOIN kelas AS k ON p.id_kelas=k.id_kelas ORDER BY sampai DESC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;		
	}
	function kelas($guru)
	{	
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT k.id_kelas, nama_kelas FROM kelas AS k JOIN menu_subkelas AS s ON k.id_kelas=s.id_kelas WHERE id_guru='$guru' ORDER BY nama_kelas ASC");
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
	function simpan($lembaga, $guru, $sms, $tapel, $kelas, $murid, $status, $ket, $dari, $sampai)
	{			
		for($i=0; $i<count($murid); $i++){
			mysqli_query($this->koneksi,"INSERT INTO perizinan VALUES('0', '$lembaga','$guru', '$sms', '$tapel', '$kelas', '$murid[$i]', '$status', '$ket', '$dari', '$sampai')");
		}
	}
	function hapus($id)
	{			
		mysqli_query($this->koneksi,"DELETE FROM perizinan WHERE id_perizinan='$id'");			
	}
}

?>