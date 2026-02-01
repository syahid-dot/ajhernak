<?php 
class database{
	var $host = "localhost";
	var $username = "absensi_smpm";
	var $password = "Db25GsHPgJ9CRmhFLcA4";
	var $database = "absensi_smpm";
	var $koneksi;
	
	//__construct dijalankan automatis
	function __construct(){
		$this->koneksi = mysqli_connect($this->host, $this->username, $this->password,$this->database);
	}
	function menu($lembaga, $guru)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT u.id_menu, icon, nama_utama, link FROM menuutama AS u JOIN menu_subdetail AS s on s.id_menu=u.id_menu WHERE id_lembaga='$lembaga' and id_guru='$guru'");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function menusub($menu, $lembaga, $guru)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT icon, nama_submenu, link, id_sub FROM menu_sub AS m JOIN menu_subdetail AS d ON m.id_submenu=d.id_sub WHERE d.id_menu='$menu' and id_lembaga='$lembaga' and id_guru='$guru'");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function menujml($menu, $lembaga, $guru)
	{
		$query = mysqli_query($this->koneksi,"SELECT COUNT(id_sub) AS jml FROM menu_subdetail WHERE id_menu='$menu'and id_lembaga='$lembaga' and id_guru='$guru'");
		$row = mysqli_fetch_array($query);		
		return @$row;
	}
	function hakx($url)
	{
		$query = mysqli_query($this->koneksi,"SELECT d.id_menu FROM menu_subdetail AS d JOIN menuutama AS m ON m.id_menu=d.id_menu WHERE link='$url'");
		$row = mysqli_fetch_array($query);		
		return @$row;
	}
	function haky($url)
	{
		$query = mysqli_query($this->koneksi,"SELECT d.id_sub, d.id_menu FROM menu_subdetail AS d JOIN menu_sub AS s ON d.id_sub=s.id_submenu WHERE link='$url' or link1='$url' or link2='$url' or link3='$url' or link4='$url' or link5='$url' or link6='$url' or link7='$url' or link8='$url'");
		$row = mysqli_fetch_array($query);		
		return @$row;
	}
	public function bayar($lembaga){
		$query = mysqli_query($this->koneksi,"SELECT id_bayar, nama_bayar FROM pembayaranjenis WHERE id_lembaga='$lembaga' ORDER BY nama_bayar ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function kelas($lembaga){
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT id_kelas, nama_kelas FROM kelas WHERE id_lembaga='$lembaga' and ket=0 ORDER BY nama_kelas ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	public function murid($kelas){
		$query = mysqli_query($this->koneksi,"SELECT id_murid, nis, nama_murid FROM murid WHERE id_kelas='$kelas' ORDER BY nama_murid ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}		
	function simpan($lembaga, $guru, $tapel, $sms, $bayar, $kelas, $murid, $tgl, $uang, $ket)
	{	
	$byr = explode("-",$bayar);
	$mrd = explode("-",$murid);		
		$lain = "Pembayaran ".$byr[1]." Atas Nama ".$mrd[1];
		mysqli_query($this->koneksi,"INSERT INTO pemasukan VALUES('0', '$lembaga', '$guru', '$tapel', '$sms', '$kelas', '$mrd[0]', '$byr[1]', '$tgl', '$uang', '$lain',  '')");
		$last_id = $this->koneksi->insert_id;
		mysqli_query($this->koneksi,"INSERT INTO saldo VALUES('0', '$lembaga', '$tapel', '$sms', '$tgl', '$last_id', '', '$lain', '$uang')");
	}
	function tampil($lembaga, $tgl)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_pemasukan, jenismasuk, nominal, keterangan, nama_kelas, nama_murid FROM pemasukan AS p JOIN kelas AS k ON p.id_kelas=k.id_kelas JOIN murid AS m ON p.id_murid=m.id_murid WHERE p.id_lembaga='$lembaga' and jenismasuk!='SPP' and p.tanggal='$tgl' ORDER BY nama_kelas ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;		
	}
	function cetak($id)
	{	
		$query = mysqli_query($this->koneksi,"SELECT jenismasuk, nominal, keterangan, nama_kelas, nama_murid FROM pemasukan AS p JOIN kelas AS k ON p.id_kelas=k.id_kelas JOIN murid AS m ON p.id_murid=m.id_murid WHERE p.id_pemasukan='$id'");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;		
	}
	function hapus($id)
	{			
		mysqli_query($this->koneksi,"DELETE FROM saldo WHERE id_masuk='$id'");					
		mysqli_query($this->koneksi,"DELETE FROM pemasukan WHERE id_pemasukan='$id'");
	}	
}

?>