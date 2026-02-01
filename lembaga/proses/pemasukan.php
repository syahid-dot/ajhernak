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
	public function pemasukan($lembaga){
		$query = mysqli_query($this->koneksi,"SELECT id_pema, namapema FROM pemasukanjenis WHERE id_lembaga='$lembaga' ORDER BY namapema ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}		
	function simpan($lembaga, $guru, $tapel, $sms, $pema, $tgl, $uang, $ket)
	{	
		mysqli_query($this->koneksi,"INSERT INTO pemasukan VALUES('0', '$lembaga', '$guru', '$tapel', '$sms', '', '', '$pema', '$tgl', '$uang', '$ket', '')");
		$last_id = $this->koneksi->insert_id;
		$lain = "Dana Masuk Dari ".$pema;
		mysqli_query($this->koneksi,"INSERT INTO saldo VALUES('0', '$lembaga', '$tapel', '$sms', '$tgl', '$last_id', '', '$lain', '$uang')");
	}
	function tampil($lembaga, $tgl, $tapel)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_pemasukan, jenismasuk, nominal, keterangan FROM pemasukan WHERE id_lembaga='$lembaga' and id_tapel='$tapel' and jenismasuk!='SPP' and jenismasuk NOT IN(SELECT nama_bayar FROM pembayaranjenis) ORDER BY id_pemasukan ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;		
	}
	function datahapus($id)
	{	
		$query = mysqli_query($this->koneksi,"SELECT jenismasuk, nominal, keterangan FROM pemasukan WHERE id_pemasukan='$id'");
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