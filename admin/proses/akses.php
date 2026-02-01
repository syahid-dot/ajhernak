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
	function tampil($guru)
	{	
		$query = mysqli_query($this->koneksi,"SELECT nama_guru, kelamin, nama_jbt FROM guru AS g LEFT JOIN jabatan_guru AS jg ON g.id_guru=jg.id_guru LEFT JOIN jabatan AS j ON j.id_jbt=jg.id_jbt WHERE g.id_guru='$guru'");
		$row = mysqli_fetch_array($query);
		return @$row;
	}
	function menuakses()
	{	
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT id_guru FROM menu_subdetail");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function akseskelas($guru, $kelas)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_kelas FROM menu_subkelas WHERE id_guru='$guru' and id_kelas='$kelas'");
		$row = mysqli_fetch_array($query);
		return @$row;
	}
	function kelas($lembaga)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_kelas, nama_kelas FROM kelas WHERE id_lembaga='$lembaga' and ket=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function aksesguru($guru, $akses)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_guruakses FROM menu_subguru WHERE id_guru='$guru' and id_guruakses='$akses'");
		$row = mysqli_fetch_array($query);
		return @$row;
	}
	function guru($lembaga)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_guru, nama_guru, kelamin FROM guru WHERE id_lembaga='$lembaga'");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function aksesmenu($guru, $menu)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_menu FROM menu_subdetail WHERE id_guru='$guru' and id_menu='$menu'");
		$row = mysqli_fetch_array($query);
		return @$row;
	}
	function menu()
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_menu, nama_utama FROM menuutama");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function sub($menu)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_submenu FROM menu_sub WHERE id_menu='$menu'");
		$row = mysqli_fetch_array($query);
		return @$row;
	}
	function submenu($menu)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_submenu, nama_submenu FROM menu_sub WHERE id_menu='$menu'");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function simpanmenu($lembaga, $nama, $menu)
	{						
		mysqli_query($this->koneksi,"INSERT INTO menu_subdetail VALUES('0', $lembaga, $menu, '', '$nama')");
	}
	function deletemenu($lembaga, $nama, $menu)
	{						
		mysqli_query($this->koneksi,"DELETE FROM menu_subdetail WHERE id_lembaga='$lembaga' and id_menu='$menu' and id_guru='$nama'");
	}
	function simpansub($lembaga, $nama, $submenu)
	{					
		for($i=0; $i<count($submenu); $i++){
			$tmp = explode("#", $submenu[$i]);
			$sub = $tmp[0];
			$menu = $tmp[1];
			mysqli_query($this->koneksi,"INSERT INTO menu_subdetail VALUES('0', '$lembaga', '$menu', '$sub', '$nama')");
		}
	}
	function deletesub($lembaga, $nama, $menu)
	{						
		mysqli_query($this->koneksi,"DELETE FROM menu_subdetail WHERE id_lembaga='$lembaga' and id_menu='$menu' and id_guru='$nama'");
	}
	function akseslihat($lembaga, $guru)
	{	
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT d.id_menu, nama_utama FROM menu_subdetail AS d JOIN menuutama AS m ON m.id_menu=d.id_menu WHERE d.id_lembaga='$lembaga' and id_guru='$guru'");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function aksesdetail($lembaga, $menu, $guru)
	{	
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT nama_submenu FROM menu_sub AS m JOIN menu_subdetail AS d ON m.id_submenu=d.id_sub WHERE id_lembaga='$lembaga' and d.id_menu='$menu' and id_guru='$guru'");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function simpan($nama, $kelas, $guru, $menu)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_guru FROM menu_subdetail WHERE id_guru='$nama'");
		$row = mysqli_fetch_array($query);
		if(is_null($row)){		
			if($kelas!=""){
				for($i=0; $i<count($kelas); $i++){
					mysqli_query($this->koneksi,"INSERT INTO menu_subkelas VALUES('0', '$nama', '$kelas[$i]')");
				}
			}
			for($i=0; $i<count($guru); $i++){
				mysqli_query($this->koneksi,"INSERT INTO menu_subguru VALUES('0', '$nama', '$guru[$i]')");
			}			
		}else{
			mysqli_query($this->koneksi,"DELETE FROM menu_subkelas WHERE id_guru='$nama'");
			mysqli_query($this->koneksi,"DELETE FROM menu_subguru WHERE id_guru='$nama'");			
			if($kelas!=""){
				for($i=0; $i<count($kelas); $i++){
					mysqli_query($this->koneksi,"INSERT INTO menu_subkelas VALUES('0', '$nama', '$kelas[$i]')");
				}
			}
			for($i=0; $i<count($guru); $i++){
				mysqli_query($this->koneksi,"INSERT INTO menu_subguru VALUES('0', '$nama', '$guru[$i]')");
			}
		}
	}
}
?>