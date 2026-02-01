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
		$query = mysqli_query($this->koneksi,"SELECT id_kelas, nama_kelas, jenjang, nama_jurusan FROM kelas AS k JOIN jurusan AS j ON k.id_jurusan=j.id_jurusan WHERE k.id_lembaga='$lembaga' and k.ket=0 ORDER BY nama_kelas ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function lembaga($lembaga)
	{			
		$query = mysqli_query($this->koneksi,"SELECT lamapendidikan FROM lembaga WHERE id_lembaga='$lembaga' and ket=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function jurusan($lembaga)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_jurusan, nama_jurusan FROM jurusan WHERE id_lembaga='$lembaga' and ket=0 ORDER BY id_jurusan ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function simpan($lembaga, $jurusan, $jenjang, $kelas)
	{	
		for($i=0; $i<count($kelas); $i++){
			if($kelas[$i]!=""){
				mysqli_query($this->koneksi,"INSERT INTO kelas VALUES ('0', '$lembaga', '$jurusan', '$jenjang', '$kelas[$i]', '0')");
			}
		}		
	}
	function edit($id)
	{			
		$query = mysqli_query($this->koneksi,"SELECT * FROM kelas WHERE id_kelas='$id'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function update($id, $jurusan, $jenjang, $kelas)
	{			
		mysqli_query($this->koneksi,"UPDATE kelas SET id_jurusan='$jurusan', jenjang='$jenjang', nama_kelas='$kelas' WHERE id_kelas='$id'");
	}
	function datahapus($id)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_kelas, nama_kelas, jenjang, nama_jurusan FROM kelas AS k JOIN jurusan AS j ON k.id_jurusan=j.id_jurusan WHERE id_kelas='$id'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function absen($id)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_absen_mapel FROM absen_mapel WHERE id_kelas='$id' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function jadwal($id)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_jadwal FROM jadwal WHERE id_kelas='$id' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function murid($id)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_murid FROM murid WHERE id_kelas='$id' and ket=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function hapus($id)
	{					
		$absensi = mysqli_query($this->koneksi,"SELECT id_absen_mapel FROM absen_mapel WHERE id_kelas='$id'");
		$row = mysqli_fetch_array($absensi);
		
		$jadwal = mysqli_query($this->koneksi,"SELECT id_jadwal FROM jadwal WHERE id_kelas='$id'");
		$row1 = mysqli_fetch_array($jadwal);
		
		$murid = mysqli_query($this->koneksi,"SELECT id_murid FROM murid WHERE id_kelas='$id' and ket=1");
		$row2 = mysqli_fetch_array($murid);
		if(is_null($row) and (is_null($row1)) and (is_null($row2))){
			$query = mysqli_query($this->koneksi,"DELETE FROM kelas WHERE id_kelas='$id'");
		}else{
			$query = mysqli_query($this->koneksi,"UPDATE kelas SET ket=1 WHERE id_kelas='$id'");
		}
	}
	function baru()
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_kelas, nama_kelas FROM kelas WHERE jenjang!=1 and ket=0 ORDER BY nama_kelas ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function muridget($id)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_murid, nama_murid FROM murid WHERE id_kelas='$id' and ket=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function naik($lama, $baru, $murid)
	{
	    if($baru=='lulus'){
	        mysqli_query($this->koneksi,"UPDATE murid SET id_kelas='0', ket=2 WHERE id_murid='$murid'");
	    }else{
	        mysqli_query($this->koneksi,"UPDATE murid SET id_kelas='$baru' WHERE id_murid='$murid'");
	    }
	}
}
?>