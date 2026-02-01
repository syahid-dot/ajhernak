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
	public function uang($murid, $uang, $lembaga, $guru){
		$query = mysqli_query($this->koneksi,"SELECT * FROM spp_nominal WHERE id_siswa='$murid'");
		$data_uang = $query->fetch_array();
		$cek = isset($data_uang['id_siswa']) ? $data_uang['id_siswa'] : '';
		if($cek==true)
		{					
			mysqli_query($this->koneksi,"UPDATE spp_nominal SET id_guru='$guru', jumlah='$uang' WHERE id_siswa='$murid'");
		}else{
			mysqli_query($this->koneksi,"INSERT INTO spp_nominal VALUES('0', '$lembaga', '$guru', '$murid', '$uang')");
		}
	}
	function nominaluang($murid)
	{
		$data[]="";
		$query = mysqli_query($this->koneksi,"SELECT jumlah FROM spp_nominal WHERE id_siswa='$murid'");
		$data_nominal = $query->fetch_array();
		$cek = isset($data_nominal['jumlah']) ? $data_nominal['jumlah'] : '';
		if($cek==true){
			$data['jumlah'] = $data_nominal['jumlah'];
		}else{
			$data['jumlah'] = 0;
		}
		return $data;
	}
	function bulan($murid, $tapel)
	{	
		$cek = mysqli_query($this->koneksi,"SELECT nama_pan FROM bulan WHERE nama_pan NOT IN(SELECT bulanspp FROM pemasukan WHERE id_tapel='$tapel' and id_murid='$murid' and jenismasuk='SPP')");
		$cek1 = $cek->fetch_array();
		if($cek1!=""){
			$query = mysqli_query($this->koneksi,"SELECT nama_pan FROM bulan WHERE nama_pan NOT IN(SELECT bulanspp FROM pemasukan WHERE id_tapel='$tapel' and id_murid='$murid' and jenismasuk='SPP')");
			while($data_bulan = $query->fetch_array()){	
				$data[]=$data_bulan;
			}
			return $data;
		}else{
			$data[0]['nama_pan']="Kosong";
			return $data;
		}
	}
	function simpan($lembaga, $guru, $tapel, $sms, $kelas, $murid, $tgl, $uang, $bulan)
	{	
	$tmp = explode("-",$murid);
		for($i=0; $i<count($bulan); $i++){			
			$spp = "SPP ".$bulan[$i]." Atas Nama ".$tmp[1];
			mysqli_query($this->koneksi,"INSERT INTO pemasukan VALUES('0', '$lembaga', '$guru', '$tapel', '$sms', '$kelas', '$tmp[0]', 'SPP', '$tgl', '$uang', '$spp',  '$bulan[$i]')");
			$last_id = $this->koneksi->insert_id;
			mysqli_query($this->koneksi,"INSERT INTO saldo VALUES('0', '$lembaga', '$tapel', '$sms', '$tgl', '$last_id', '', '$spp', '$uang')");
		}		
	}
	function tampil($lembaga, $tgl)
	{	
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT SUM(nominal) AS jml, p.tanggal, p.id_murid, nama_kelas, nama_murid FROM pemasukan AS p JOIN kelas AS k ON p.id_kelas=k.id_kelas JOIN murid AS m ON p.id_murid=m.id_murid WHERE p.id_lembaga='$lembaga' and jenismasuk='SPP' and p.tanggal='$tgl' GROUP BY p.id_murid ORDER BY nama_kelas ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;		
	}
	function info($lembaga)
	{	
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT SUM(nominal) AS jml, p.tanggal, p.id_murid, nama_kelas, nama_murid FROM pemasukan AS p JOIN kelas AS k ON p.id_kelas=k.id_kelas JOIN murid AS m ON p.id_murid=m.id_murid WHERE p.id_lembaga='$lembaga' and jenismasuk='SPP' GROUP BY p.id_murid ORDER BY nama_kelas ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;		
	}
	function bulen($tgl, $murid)
	{	
		$query = mysqli_query($this->koneksi,"SELECT bulanspp, nominal FROM pemasukan WHERE tanggal='$tgl' and jenismasuk='SPP' and id_murid='$murid'");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;		
	}
	function cetak($tgl, $murid)
	{	
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT SUM(nominal) AS jml, p.tanggal, p.id_murid, nama_kelas, nama_murid FROM pemasukan AS p JOIN kelas AS k ON p.id_kelas=k.id_kelas JOIN murid AS m ON p.id_murid=m.id_murid WHERE p.id_murid='$murid' and jenismasuk='SPP' and p.tanggal='$tgl' GROUP BY p.id_murid");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;		
	}
	function hapus($tgl, $mrd)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_pemasukan FROM pemasukan WHERE tanggal='$tgl' and jenismasuk='SPP' and id_murid='$mrd'");
		while($row = mysqli_fetch_array($query)){
			mysqli_query($this->koneksi,"DELETE FROM saldo WHERE id_masuk='$row[id_pemasukan]'");			
		}
		mysqli_query($this->koneksi,"DELETE FROM pemasukan WHERE tanggal='$tgl' and jenismasuk='SPP' and id_murid='$mrd'");
	}
}

?>