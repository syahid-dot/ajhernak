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
	function tampilhariini($lembaga, $tgl)
	{	
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT nama_jam, nama_mapel, nama_kelas, tgl_absen_mapel, a.status FROM absen_mapel AS a JOIN jam AS j ON j.id_jam=jamke JOIN mapel AS m ON a.id_mapel=m.id_mapel JOIN kelas AS k ON a.id_kelas=k.id_kelas WHERE tgl_absen_mapel='$tgl' and a.id_lembaga='$lembaga' and done=0 ORDER BY nama_jam ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function tampil($lembaga)
	{	
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT nama_jam, nama_mapel, nama_kelas, tgl_absen_mapel FROM absen_mapel AS a JOIN jam AS j ON j.id_jam=jamke JOIN mapel AS m ON a.id_mapel=m.id_mapel JOIN kelas AS k ON a.id_kelas=k.id_kelas WHERE a.id_lembaga='$lembaga' and done=0 ORDER BY k.id_kelas, nama_jam");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function tampilinfo($lembaga)
	{	
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT a.id_kelas, a.id_mapel, tgl_absen_mapel, a.status, nama_mapel, nama_kelas FROM absen_mapel AS a JOIN jam AS j ON j.id_jam=jamke JOIN mapel AS m ON a.id_mapel=m.id_mapel JOIN kelas AS k ON a.id_kelas=k.id_kelas WHERE a.id_lembaga='$lembaga' and done=0 ORDER BY tgl_absen_mapel DESC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function hari()
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_hari, nama_hari FROM hari");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function kelas($lembaga)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_kelas, nama_kelas FROM kelas WHERE id_lembaga='$lembaga' and ket=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function mapel($lembaga)
	{	
		$query = mysqli_query($this->koneksi,"SELECT id_mapel, nama_mapel FROM mapel WHERE id_lembaga='$lembaga' and ket=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function jam($hari, $mapel, $kelas)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT j.id_jam, nama_jam, jd.id_guru, nama_guru FROM jadwal AS jd JOIN jam AS j ON j.id_jam=jd.id_jam JOIN guru AS g ON g.id_guru=jd.id_guru WHERE id_kelas='$kelas' and id_mapel='$mapel' and j.id_hari='$hari' and jd.done=0");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function ada($kelas, $mapel, $tanggal)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_guru, status FROM absen_mapel WHERE id_mapel='$mapel' and id_kelas='$kelas' and tgl_absen_mapel='$tanggal'");
		$row = mysqli_fetch_array($query);		
		return @$row;
	}
	function murid($kelas)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_murid, nama_murid FROM murid WHERE id_kelas='$kelas' and ket=0 ORDER BY id_murid ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function ck($mapel, $murid, $tgl)
	{
		$query = mysqli_query($this->koneksi,"SELECT ck, bukti, id_absen_mapel FROM absen_mapel where id_mapel='$mapel' and id_siswa=$murid and tgl_absen_mapel='$tgl'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function jummurid($kelas)
	{
		$query = mysqli_query($this->koneksi,"SELECT COUNT(id_murid) as jml FROM murid WHERE id_kelas='$kelas' and ket=0");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function jumabsen($kelas, $mapel, $tgl)
	{
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT id_siswa) as jum FROM absen_mapel WHERE id_kelas='$kelas' and id_mapel='$mapel' and tgl_absen_mapel='$tgl'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}	
	function simpan($lembaga, $guru, $murid, $jam, $mapel, $kelas, $ket, $tgl, $sms, $bln, $tapel, $status, $alasan)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_siswa, id_absen_mapel FROM absen_mapel WHERE id_siswa='$murid' and id_mapel='$mapel' and id_kelas='$kelas' and tgl_absen_mapel='$tgl'");
		$row = mysqli_fetch_array($query);
		if(is_null($row)){
			for($i=0; $i<count($jam); $i++){
				$query = mysqli_query($this->koneksi,"INSERT INTO absen_mapel VALUES ('0', '$lembaga', '$guru', '$murid', '$jam[$i]', '$mapel', '$kelas', '$ket', '$tgl', '$sms', '$bln', '$tapel', '', '$status', '$alasan', '0')");
			}
		}else{
			for($i=0; $i<count($jam); $i++){
				$query = mysqli_query($this->koneksi,"UPDATE absen_mapel SET ck='$ket' WHERE id_siswa='$murid' and id_mapel='$mapel' and id_kelas='$kelas' and tgl_absen_mapel='$tgl'");
			}
		}
	}
	function datasudah($mapel, $kelas, $tanggal)
	{
		$query = mysqli_query($this->koneksi,"SELECT am.id_mapel, nama_mapel, am.id_kelas, nama_kelas, tgl_absen_mapel FROM absen_mapel AS am JOIN kelas AS k ON k.id_kelas=am.id_kelas JOIN mapel AS mp ON mp.id_mapel=am.id_mapel WHERE am.id_mapel='$mapel' and am.id_kelas='$kelas' and tgl_absen_mapel='$tanggal'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	//absensilihat
	function jamjumedit($kelas, $mapel, $tgl)
	{
		$query = mysqli_query($this->koneksi,"SELECT COUNT(DISTINCT jamke) AS jml FROM absen_mapel WHERE id_kelas='$kelas' and id_mapel='$mapel' and tgl_absen_mapel='$tgl'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function jamedit($kelas, $mapel, $tgl)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT nama_jam, jamke FROM absen_mapel AS a JOIN jam AS j ON a.jamke=j.id_jam WHERE id_kelas='$kelas' and id_mapel='$mapel' and tgl_absen_mapel='$tgl'");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function siswaedit($kelas, $mapel, $tgl)
	{
		$query = mysqli_query($this->koneksi,"SELECT DISTINCT id_murid, nama_murid FROM murid AS m JOIN absen_mapel AS a ON m.id_murid=a.id_siswa where id_mapel='$mapel' and a.id_kelas=$kelas and tgl_absen_mapel='$tgl' ORDER BY id_murid ASC");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function jamckedit($murid, $jam, $mapel, $kelas, $tgl)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_absen_mapel, ck FROM absen_mapel where id_siswa=$murid and jamke='$jam' and id_mapel='$mapel' and id_kelas='$kelas' and tgl_absen_mapel='$tgl'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	//absensiedit
	function dataedit($id)
	{
		$query = mysqli_query($this->koneksi,"SELECT id_siswa, nama_murid, am.id_mapel, nama_mapel, am.id_kelas, nama_kelas, tgl_absen_mapel FROM absen_mapel AS am JOIN murid AS m ON am.id_siswa=m.id_murid JOIN kelas AS k ON k.id_kelas=am.id_kelas JOIN mapel AS mp ON mp.id_mapel=am.id_mapel WHERE id_absen_mapel='$id'");
		$row = mysqli_fetch_array($query);			
		return @$row;
	}
	function dataeditck($murid, $mapel, $kelas, $tgl)
	{
		$query = mysqli_query($this->koneksi,"SELECT jamke, ck FROM absen_mapel WHERE id_siswa='$murid' and id_mapel='$mapel' and id_kelas='$kelas' and tgl_absen_mapel='$tgl'");
		while($row = mysqli_fetch_array($query)){
			$data[]=$row;
		}
		return @$data;
	}
	function update($kelas, $mapel, $tanggal, $nama, $jam, $ck)
	{
	for($i=0; $i<count($jam); $i++){
		$query = mysqli_query($this->koneksi,"UPDATE absen_mapel SET ck='$ck[$i]' WHERE id_siswa='$nama' and jamke='$jam[$i]' and id_mapel='$mapel' and id_kelas='$kelas' and tgl_absen_mapel='$tanggal'");	
		}
	}
	function lihathapus($kelas, $mapel, $tanggal, $nama)
	{
		$query = mysqli_query($this->koneksi,"DELETE FROM absen_mapel WHERE id_siswa='$nama' and id_mapel='$mapel' and id_kelas='$kelas' and tgl_absen_mapel='$tanggal'");	
	}
	function hapus($kelas, $mapel, $tanggal)
	{
		$query = mysqli_query($this->koneksi,"DELETE FROM absen_mapel WHERE id_mapel='$mapel' and id_kelas='$kelas' and tgl_absen_mapel='$tanggal'");	
	}
}
?>