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
	function jam($hari, $lembaga)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_jam, jam_awal, jam_akhir, nama_jam FROM jam WHERE id_lembaga='$lembaga' and id_hari='$hari' and ket=0");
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
	function simpan($lembaga, $guru, $nama, $hari, $jam1, $jam2)
	{			
		for($j=0; $j<count($nama); $j++){
			mysqli_query($this->koneksi,"INSERT INTO jam VALUES('0', '$lembaga', '$guru', '$hari', '$jam1[$j]', '$jam2[$j]', '$nama[$j]', '0')");
		}	
	}
	function edit($id)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_jam, j.id_hari, nama_hari, jam_awal, jam_akhir, nama_jam FROM jam AS j JOIN hari AS h ON j.id_hari=h.id_hari WHERE id_jam='$id'");
		$row = mysqli_fetch_array($query);		
		return @$row;	
	}
	function update($id, $guru, $nama, $awal, $akhir)
	{			
		$query = mysqli_query($this->koneksi,"UPDATE jam SET id_guru='$guru', jam_awal='$awal', jam_akhir='$akhir', nama_jam='$nama' WHERE id_jam='$id'");		
	}
	function jadwal($jam)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_jadwal FROM jadwal WHERE id_jam='$jam' and done=0");
		$row = mysqli_fetch_array($query);		
		return @$row;	
	}
	function hapus($id)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_jadwal FROM jadwal WHERE id_jam='$id' and done=1");
		$row = mysqli_fetch_array($query);		
		if(is_null($row)){
			$query = mysqli_query($this->koneksi,"DELETE FROM jam WHERE id_jam='$id'");
		}else{
			$query = mysqli_query($this->koneksi,"UPDATE jam SET ket=1 WHERE id_jam='$id'");
		}			
	}
	function tampil($lembaga)
	{	
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT j.id_hari, nama_hari FROM hari AS h JOIN jam AS j ON j.id_hari=h.id_hari WHERE id_lembaga='$lembaga'");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}	
}
?>