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
		$query = mysqli_query($this->koneksi,"SELECT id_jurusan, nama_jurusan FROM jurusan WHERE id_lembaga='$lembaga' and ket=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function simpan($lembaga, $nama)
	{			
		mysqli_query($this->koneksi,"INSERT INTO jurusan VALUES('0', '$lembaga', '$nama', '0')");			
	}
	function edit($id, $nama)
	{			
		mysqli_query($this->koneksi,"UPDATE jurusan SET nama_jurusan='$nama' WHERE id_jurusan='$id'");
	}
	function jadwal($id)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_jadwal FROM jadwal WHERE id_jurusan='$id' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function kelas($id)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_kelas FROM kelas WHERE id_jurusan='$id'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function hapus($id)
	{			
		$jadwal = mysqli_query($this->koneksi,"SELECT id_jadwal FROM jadwal WHERE id_jurusan='$id' and done=1");		
		$row = mysqli_fetch_array($jadwal);
		
		$kelas = mysqli_query($this->koneksi,"SELECT id_kelas FROM kelas WHERE id_jurusan='$id'");
		$row1 = mysqli_fetch_array($kelas);
		if((is_null($row)) and (is_null($row1))){
			$query = mysqli_query($this->koneksi,"DELETE FROM jurusan WHERE id_jurusan='$id'");
		}else{
			$query = mysqli_query($this->koneksi,"UPDATE jurusan SET ket=1 WHERE id_jurusan='$id'");
		}
	}
}
?>