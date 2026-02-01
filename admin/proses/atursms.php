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
		$query = mysqli_query($this->koneksi,"SELECT id_atur, aktif, nama_semester, t.id_tapel, nama_tapel FROM semester AS s JOIN atur_tapel AS a ON s.id_semester=a.id_sms JOIN tapel AS t on a.id_tapel=t.id_tapel WHERE a.id_lembaga='$lembaga' and ket=0 ORDER BY a.id_tapel DESC, id_sms DESC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function tapel($lembaga)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_tapel, nama_tapel FROM tapel WHERE id_lembaga='$lembaga' ORDER BY id_tapel DESC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function semester()
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_semester, nama_semester FROM semester");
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
	function ceksimpan($id, $idtapel, $sms)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_atur FROM atur_tapel WHERE id_lembaga='$id' and id_tapel='$idtapel' and id_sms='$sms'");
		$row = mysqli_fetch_array($query);						
		return @$row;
	}
	function simpan($id, $idtapel, $sms)
	{	
		mysqli_query($this->koneksi,"UPDATE atur_tapel SET aktif=0 WHERE id_lembaga='$id'");	
		mysqli_query($this->koneksi,"INSERT INTO atur_tapel VALUES('0', '$id', '$idtapel', '$sms', '1', '0')");
	}	
	function datahapus($id)
	{			
		$query = mysqli_query($this->koneksi,"SELECT a.id_tapel, id_sms, aktif, nama_semester, nama_tapel FROM atur_tapel AS a JOIN semester AS s ON s.id_semester=a.id_sms JOIN tapel AS t on a.id_tapel=t.id_tapel WHERE id_atur='$id'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function jabatanhapus($tapel)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_jabatanguru FROM jabatan_guru WHERE id_tapel='$tapel' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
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
	function hapus($id, $tapel, $sms)
	{	
		$jabatan = mysqli_query($this->koneksi,"SELECT id_jabatanguru FROM jabatan_guru WHERE id_tapel='$tapel' and id_semester='$sms'");		
		$row = mysqli_fetch_array($jabatan);
		
		$absen = mysqli_query($this->koneksi,"SELECT id_absen_mapel FROM absen_mapel WHERE semester='$sms' and tapel='$tapel'");
		$row1 = mysqli_fetch_array($absen);
		
		$jadwal = mysqli_query($this->koneksi,"SELECT id_jadwal FROM jadwal WHERE id_semester='$sms' and id_tapel='$tapel'");
		$row2 = mysqli_fetch_array($jadwal);
				
		if(is_null($row) and (is_null($row1)) and (is_null($row2))){
			$query = mysqli_query($this->koneksi,"DELETE FROM atur_tapel WHERE id_atur='$id'");
		}else{
			$query = mysqli_query($this->koneksi,"UPDATE atur_tapel SET ket=1 WHERE id_atur='$id'");
		}
	}
}
?>