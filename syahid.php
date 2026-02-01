<?php
	$host = "localhost";
	$username = "smkmatsd_absensi";
	$password = "absensi2025";
	$database = "smkmatsd_absensi";
$conn = mysqli_connect($host, $username, $password, $database);
if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
    $query = mysqli_query($conn,"SELECT * FROM jadwal");
    while($d = mysqli_fetch_array($query)){
		    //mysqli_query($conn,"INSERT INTO jadwal VALUES('', '$d[id_users]', '$d[id_lembaga]', '$d[id_jurusan]', '$d[id_kelas]', '$d[id_hari]', '$d[id_jam]', '$d[id_mapel]', '$d[id_guru]', '2', '1', '0')");
		}

?>