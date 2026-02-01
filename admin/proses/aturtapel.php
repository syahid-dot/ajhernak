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
		$query = mysqli_query($this->koneksi,"SELECT id_tapel, nama_tapel FROM tapel WHERE id_lembaga='$lembaga' and ketx=0 ORDER BY id_tapel DESC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}	
	function jadwal($lembaga)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_jadwal FROM jadwal WHERE id_lembaga='$lembaga' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}	
	function absen($lembaga)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_absen_mapel FROM absen_mapel WHERE id_lembaga='$lembaga' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function jabatan($lembaga)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_jabatanguru FROM jabatan_guru AS g JOIN jabatan AS j ON j.id_jbt=g.id_jbt WHERE id_lembaga='$lembaga' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}	
	function simpan($id, $nama)	
	{	
		$tapel = mysqli_query($this->koneksi,"SELECT id_tapel FROM tapel WHERE nama_tapel='$nama'");
		$row = mysqli_fetch_array($tapel);
				
		if(is_null($row)){
			mysqli_query($this->koneksi,"INSERT INTO tapel VALUES('0', '$id', '$nama', '0')");
		}
	}
	function update($id, $nama)
	{	
		mysqli_query($this->koneksi,"UPDATE tapel SET nama_tapel='$nama' WHERE id_tapel='$id'");
	}	
	function jadwalhapus($tapel)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_jadwal FROM jadwal WHERE id_tapel='$tapel' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}	
	function absenhapus($tapel)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_absen_mapel FROM absen_mapel WHERE tapel='$tapel' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function jabatanhapus($tapel)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_jabatanguru FROM jabatan_guru AS g JOIN jabatan AS j ON j.id_jbt=g.id_jbt WHERE id_tapel='$tapel' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function hapus($tapel)
	{			
		$jabatan = mysqli_query($this->koneksi,"SELECT id_jabatanguru FROM jabatan_guru WHERE id_tapel='$tapel'");		
		$row = mysqli_fetch_array($jabatan);
		
		$absen = mysqli_query($this->koneksi,"SELECT id_absen_mapel FROM absen_mapel WHERE tapel='$tapel'");
		$row1 = mysqli_fetch_array($absen);
		
		$jadwal = mysqli_query($this->koneksi,"SELECT id_jadwal FROM jadwal WHERE id_tapel='$tapel'");
		$row2 = mysqli_fetch_array($jadwal);
				
		if((is_null($row)) and (is_null($row1)) and (is_null($row2))){
			$query = mysqli_query($this->koneksi,"DELETE FROM tapel WHERE id_tapel='$tapel'");
		}else{
			$query = mysqli_query($this->koneksi,"UPDATE tapel SET ketx=1 WHERE id_tapel='$tapel'");
		}
	}
}
?>