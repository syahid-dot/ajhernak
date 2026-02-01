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
	function tampil($lembaga)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_mapel, nama_mapel FROM mapel WHERE id_lembaga='$lembaga' and ket=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function simpan($lembaga, $nama)
	{	
		for($i=0; $i<count($nama); $i++){
			mysqli_query($this->koneksi,"INSERT INTO mapel VALUES('0', '$lembaga', '$nama[$i]', '0')");
		}
	}
	function edit($id, $nama)
	{			
		mysqli_query($this->koneksi,"UPDATE mapel SET nama_mapel='$nama' WHERE id_mapel='$id'");
	}
	function jadwal($id)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_jadwal FROM jadwal WHERE id_mapel='$id' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function absen($id)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_absen_mapel FROM absen_mapel WHERE id_mapel='$id' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function hapus($id)
	{			
		$jadwal = mysqli_query($this->koneksi,"SELECT id_jadwal FROM jadwal WHERE id_mapel='$id' and done=1");		
		$row = mysqli_fetch_array($jadwal);
		
		$absen = mysqli_query($this->koneksi,"SELECT id_absen_mapel FROM absen_mapel WHERE id_mapel='$id' and done=1");
		$row1 = mysqli_fetch_array($absen);
		if((is_null($row)) and (is_null($row1))){
			$query = mysqli_query($this->koneksi,"DELETE FROM mapel WHERE id_mapel='$id'");
		}else{
			$query = mysqli_query($this->koneksi,"UPDATE mapel SET ket=1 WHERE id_mapel='$id'");
		}
	}
}
?>