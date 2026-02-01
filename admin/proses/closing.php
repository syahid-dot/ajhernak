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
	function jadwal($lembaga)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_jadwal FROM jadwal WHERE id_lembaga='$lembaga' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function jadwalproses($lembaga)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_jadwal FROM jadwal WHERE id_lembaga='$lembaga' and done=0");
		while($row = mysqli_fetch_array($query)){
			mysqli_query($this->koneksi,"UPDATE jadwal SET done='1' WHERE id_lembaga='$lembaga'");	
		}		
	}	
	function absen($lembaga)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_absen_mapel FROM absen_mapel WHERE id_lembaga='$lembaga' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}	
	function absenproses($lembaga)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_absen_mapel FROM absen_mapel WHERE id_lembaga='$lembaga' and done=0");
		while($row = mysqli_fetch_array($query)){
			mysqli_query($this->koneksi,"UPDATE absen_mapel SET done='1' WHERE id_absen_mapel='$row[id_absen_mapel]'");	
		}		
	}
	function datangpulang($lembaga)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_absdp FROM absen_datangpulang WHERE id_lembaga='$lembaga' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}	
	function datangpulangproses($lembaga)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_absdp FROM absen_datangpulang WHERE id_lembaga='$lembaga' and done=0");
		while($row = mysqli_fetch_array($query)){
		mysqli_query($this->koneksi,"UPDATE absen_datangpulang SET done='1' WHERE id_absdp='$row[id_absdp]'");	
		}		
	}
	function kegiatan($lembaga)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_absen FROM absen_kegiatan WHERE id_lembaga='$lembaga' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}	
	function kegiatanproses($lembaga)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_absen FROM absen_kegiatan WHERE id_lembaga='$lembaga' and done=0");
		while($row = mysqli_fetch_array($query)){
			mysqli_query($this->koneksi,"UPDATE absen_kegiatan SET done='1' WHERE id_absen='$row[id_absen]'");	
		}		
	}
	function jabatan($lembaga)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_jabatanguru FROM jabatan_guru AS g JOIN jabatan AS j ON j.id_jbt=g.id_jbt WHERE id_lembaga='$lembaga' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}	
}
?>