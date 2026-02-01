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
		$query = mysqli_query($this->koneksi,"SELECT id_guru, nama_guru, tempat, tgl_lahir, alamat, kampus, username, password, url FROM guru WHERE id_lembaga='$lembaga' and ket=0 ORDER BY id_guru ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function simpan($lembaga, $kode, $nama, $jk, $tempat, $tanggal, $alamat, $ijazah, $kampus, $user, $pass, $url)
	{	
		$nama=addslashes($nama);
		$tempat=addslashes($tempat);
		$alamat=addslashes($alamat);
		$kampus=addslashes($kampus);
		mysqli_query($this->koneksi,"INSERT INTO guru VALUES ('0', '$lembaga', '$kode', '$nama', '$jk', '$tempat', '$tanggal', '$alamat', '$ijazah', '$kampus', '$user', '$pass', '$url', '0')");
	}
	function edit($id)
	{			
		$query = mysqli_query($this->koneksi,"SELECT * FROM guru WHERE id_guru='$id'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function update($id, $kode, $nama, $jk, $tempat, $tanggal, $alamat, $ijazah, $kampus, $user, $pass)
	{	
		$nama=addslashes($nama);
		$tempat=addslashes($tempat);
		$alamat=addslashes($alamat);
		$kampus=addslashes($kampus);
		mysqli_query($this->koneksi,"UPDATE guru SET kode_guru='$kode', nama_guru='$nama', kelamin='$jk', tempat='$tempat', tgl_lahir='$tanggal', alamat='$alamat', ijazah='$ijazah', kampus='$kampus', username='$user', password='$pass' WHERE id_guru='$id'");
	}
	function jabatan($id)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_jabatanguru FROM jabatan_guru WHERE id_guru='$id' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function absen($id)
	{			
		$query = mysqli_query($this->koneksi,"SELECT id_absen_mapel FROM absen_mapel WHERE id_guru='$id' and done=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function hapus($id)
	{			
		$jabatan = mysqli_query($this->koneksi,"SELECT id_jabatanguru FROM jabatan_guru WHERE id_guru='$id'");		
		$row = mysqli_fetch_array($jabatan);
		
		$absen = mysqli_query($this->koneksi,"SELECT id_absen_mapel FROM absen_mapel WHERE id_guru='$id'");
		$row1 = mysqli_fetch_array($absen);
		if((is_null($row)) and (is_null($row1))){
			$query = mysqli_query($this->koneksi,"DELETE FROM guru WHERE id_guru='$id'");
		}else{
			$query = mysqli_query($this->koneksi,"UPDATE guru SET ket=1 WHERE id_guru='$id'");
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
	public function import($dire, $lembaga)
	{
	 // Open uploaded CSV file with read-only mode
		$csvFile = fopen($dire, 'r');
		
		// Skip the first line
		fgetcsv($csvFile);
		while(($line = fgetcsv($csvFile, 1000, ";")) !== FALSE){
			// Get row data
		$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$charactersLength = strlen($characters);
		$randomString = '';
		for ($i = 0; $i < 60; $i++) {
			$randomString .= $characters[rand(0, $charactersLength - 1)];
		}
		$pin=$randomString;
		$nama=addslashes($line[1]);
		$tempat=addslashes($line[3]);
		$alamat=addslashes($line[5]);
		$kampus=addslashes($line[7]);
			mysqli_query($this->koneksi,"INSERT INTO guru VALUES ('0', '$lembaga', '$line[0]', '$nama', '$line[2]', '$tempat', '$line[4]', '$alamat', '$line[6]', '$kampus', '$line[8]', '$line[9]', '$pin', '0')");
		}
		// Close the CSV File
		fclose($csvFile);
	}
	function url($n){
		$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$randomString = '';	 
		for ($i = 0; $i < $n; $i++) {
			$index = rand(0, strlen($characters) - 1);
			$randomString .= $characters[$index];
			$data['akun']=$randomString;
		}
		return $randomString;
	}
}
?>