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
	function tampilguru($lembaga)
	{	
		$query = mysqli_query($this->koneksi,"SELECT u.id_guru, nama_guru, id_jabatanguru, nama_jbt FROM jabatan_guru AS g JOIN jabatan AS j ON j.id_jbt=g.id_jbt JOIN guru AS u ON g.id_guru=u.id_guru WHERE j.id_lembaga='$lembaga' and done=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function tampiljbt($lembaga)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_jbt, nama_jbt FROM jabatan WHERE id_lembaga='$lembaga' and ket=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function jabatan($lembaga)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_jbt, nama_jbt FROM jabatan WHERE id_lembaga='$lembaga' and ket=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function guru($lembaga)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_guru, kode_guru, nama_guru FROM guru WHERE id_lembaga='$lembaga' and ket=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}	
	function simpanguru($guru, $jabatan)
	{	
		$sms = mysqli_query($this->koneksi,"SELECT id_tapel, id_sms FROM atur_tapel WHERE aktif=1");		
		$sms = mysqli_fetch_array($sms);
		
		mysqli_query($this->koneksi,"INSERT INTO jabatan_guru VALUES('0', '$jabatan', '$guru', '$sms[id_tapel]', '$sms[id_sms]', '0')");			
	}
	function simpanjbt($lembaga, $nama)
	{			
		
		mysqli_query($this->koneksi,"INSERT INTO jabatan VALUES('0', '$lembaga', '$nama', '0')");			
	}
	function editguru($id)
	{			
		$query = mysqli_query($this->koneksi,"SELECT * FROM jabatan_guru WHERE id_jabatanguru='$id'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function updateguru($id, $guru, $jabatan)
	{			
		mysqli_query($this->koneksi,"UPDATE jabatan_guru SET id_jbt='$jabatan', id_guru='$guru' WHERE id_jabatanguru='$id'");
	}
	function updatejbt($id, $nama)
	{			
		mysqli_query($this->koneksi,"UPDATE jabatan SET nama_jbt='$nama' WHERE id_jbt='$id'");
	}
	function jabatanguru($id)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_jabatanguru FROM jabatan_guru WHERE id_jabatanguru='$id' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;		
	}
	function hapusguru($id)
	{					
		$query = mysqli_query($this->koneksi,"DELETE FROM jabatan_guru WHERE id_jabatanguru='$id'");		
	}
	function hapusjbt($id)
	{					
		$query = mysqli_query($this->koneksi,"SELECT id_jabatanguru FROM jabatan_guru WHERE id_jbt='$id' and done=1");		
		$row = mysqli_fetch_array($query);		
		if(is_null($row)){
			$query = mysqli_query($this->koneksi,"DELETE FROM jabatan WHERE id_jbt='$id'");
		}else{
			$query = mysqli_query($this->koneksi,"UPDATE jabatan SET ket=1 WHERE id_jbt='$id'");
		}
					
	}
}
?>