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
		$query = mysqli_query($this->koneksi,"SELECT nama_kelas, id_murid, nis, nama_murid, tempat, tanggal, alamat_murid, asal_sekolah FROM murid AS m JOIN kelas AS k ON m.id_kelas=k.id_kelas WHERE m.id_lembaga='$lembaga' and m.ket=0 and k.ket=0 ORDER BY id_murid ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function kelas($lembaga)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_kelas, nama_kelas FROM kelas WHERE id_lembaga='$lembaga' and ket=0 ORDER BY id_kelas ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function simpan($lembaga, $kelas, $nis, $nama, $tempat, $tanggal, $jk, $alamat, $sekolah)
	{	
		$nama=addslashes($nama);
		$tempat=addslashes($tempat);
		$alamat=addslashes($alamat);
		$sekolah=addslashes($sekolah);
		mysqli_query($this->koneksi,"INSERT INTO murid VALUES ('0', '$lembaga', '$kelas', '$nis', '$nama', '$tempat', '$tanggal', '$jk', '$alamat', '$sekolah', '', '', '', '0')");			
	}
	function edit($id)
	{			
		$query = mysqli_query($this->koneksi,"SELECT * FROM murid WHERE id_murid='$id'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function update($id, $kelas, $nis, $nama, $tempat, $tanggal, $jk, $alamat, $sekolah)
	{	
		$nama=addslashes($nama);
		$tempat=addslashes($tempat);
		$alamat=addslashes($alamat);
		$sekolah=addslashes($sekolah);
		mysqli_query($this->koneksi,"UPDATE murid SET id_kelas='$kelas', nis='$nis', nama_murid='$nama', tempat='$tempat', tanggal='$tanggal', jenis_kelamin='$jk', alamat_murid='$alamat', asal_sekolah='$sekolah' WHERE id_murid='$id'");
	}
	function absen($id)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_absen_mapel FROM absen_mapel WHERE id_siswa='$id' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function hapus($id)
	{					
		$query = mysqli_query($this->koneksi,"SELECT id_absen_mapel FROM absen_mapel WHERE id_siswa='$id'");
		$row = mysqli_fetch_array($query);
		if(is_null($row)){
			$query = mysqli_query($this->koneksi,"DELETE FROM murid WHERE id_murid='$id'");
		}else{
			$query = mysqli_query($this->koneksi,"UPDATE murid SET ket=1 WHERE id_murid='$id'");
		}
	}
	public function getImage($data, $path)
	{
		# Mendapatkan info name gambar, tmp name dan size gambar
		$this->file_name=$_FILES[$data]['name'];
		$this->file_dir=$_FILES[$data]['tmp_name'];
		$this->file_size=$_FILES[$data]['size'];
		# Mendapatkan informasi extensi gambar
		$this->file_extension=strtolower(pathinfo($this->file_name,PATHINFO_EXTENSION));
		# White list gambar yang boleh di upload
		$this->file_valid=array('csv');
		# Menentukan Direktori untuk menyimpan gambar
		$this->file_destinasi=$path.'/';
		# Menyimpan gambar kedalam nama baru
		$this->file_foto=$this->file_extension;

	}
	public function getImage_validateSize()
	{
		if($this->file_size>300000){
				return true;
			}else{
				return false;
			}
	}
	public function getImage_validateExtension()
	{
		# in array membandingkan ektensi yang didapatkan dengan ektensi valid yang diperbolehkan
		if(in_array($this->file_extension, $this->file_valid)){
			return true;
		}else{
			return false;
		}
	}
	public function import($dire, $kelas, $lembaga)
	{
	 // Open uploaded CSV file with read-only mode
		$csvFile = fopen($dire, 'r');
		
		// Skip the first line
		fgetcsv($csvFile);
		while(($line = fgetcsv($csvFile, 1000, ";")) !== FALSE){
			// Get row data
			$nama=addslashes($line[1]);
			$tempat=addslashes($line[2]);
			$alamat=addslashes($line[5]);
			$sekolah=addslashes($line[6]);
			mysqli_query($this->koneksi,"INSERT INTO murid VALUES ('0', '$lembaga', '$kelas', '$line[0]', '$nama', '$tempat', '$line[3]', '$line[4]', '$alamat', '$sekolah', '', '', '', '0')");
		}
		// Close the CSV File
		fclose($csvFile);
	}
	//murid berhenti
	function berhenti($lembaga)
	{	
		$query = mysqli_query($this->koneksi,"SELECT nis, nama_murid, alamat_murid, b.tanggal, keterangan FROM murid AS m JOIN murid_berhenti AS b ON m.id_murid=b.id_murid WHERE m.id_lembaga='$lembaga' ORDER BY b.tanggal ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function hapusber($id, $alasan, $tgl)
	{	
		$queryx = mysqli_query($this->koneksi,"DELETE FROM absen_mapel WHERE id_siswa='$id' and done=0");
		$queryy = mysqli_query($this->koneksi,"DELETE FROM absen_kegiatan WHERE id_murid='$id' and done=0");
		
		$query = mysqli_query($this->koneksi,"SELECT id_absen_mapel FROM absen_mapel WHERE id_siswa='$id'");
		$row = mysqli_fetch_array($query);
		
		$query1 = mysqli_query($this->koneksi,"SELECT id_absen FROM absen_kegiatan WHERE id_murid='$id'");
		$row1 = mysqli_fetch_array($query1);
		
		if(is_null($row) and (is_null($row1))){
			$query = mysqli_query($this->koneksi,"DELETE FROM murid WHERE id_murid='$id'");
		}else{
			$query = mysqli_query($this->koneksi,"UPDATE murid SET ket=1 WHERE id_murid='$id'");
			$query = mysqli_query($this->koneksi,"INSERT INTO murid_berhenti VALUES ('0', '$id', '$tgl', '$alasan')");
		}
	}
	function muridjumlah($kelas)
	{	
		$query = mysqli_query($this->koneksi,"SELECT nama_kelas, id_murid, nis, nama_murid, tempat, tanggal, alamat_murid, asal_sekolah FROM murid AS m JOIN kelas AS k ON m.id_kelas=k.id_kelas WHERE m.id_kelas='$kelas' ORDER BY id_murid ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
}
?>