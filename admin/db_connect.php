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
	
function login($user, $pass)
{
    // ambil data user berdasarkan username
    $query = mysqli_query($this->koneksi,"SELECT id_users, id_lembaga, nama_users, password FROM tbl_users WHERE username='$user'");

    $data_user = $query->fetch_array();

    if ($data_user) {

        // cek password hash
        if (password_verify($pass, $data_user['password'])) {

            // ambil tapel aktif
            $tapel = mysqli_query(
                $this->koneksi,
                "SELECT a.id_tapel, id_sms, nama_semester, nama_tapel 
                 FROM atur_tapel AS a 
                 JOIN tapel AS t ON a.id_tapel=t.id_tapel 
                 JOIN semester AS s ON s.id_semester=a.id_sms 
                 WHERE a.id_lembaga='$data_user[id_lembaga]' 
                 AND aktif=1"
            );

            $datatapel = $tapel->fetch_array();

            // set session
            $_SESSION['iduser']   = $data_user['id_users'];
            $_SESSION['sekolah']  = $data_user['id_lembaga'];
            $_SESSION['namauser'] = $data_user['nama_users'];
            $_SESSION['idtapel']  = $datatapel['id_tapel'];
            $_SESSION['tapel']    = $datatapel['nama_tapel'];
            $_SESSION['idsms']    = $datatapel['id_sms'];
            $_SESSION['sms']      = $datatapel['nama_semester'];
            $_SESSION['admin']    = TRUE;

            return TRUE;
        }
    }

    // gagal login
    return FALSE;
}

} 


?>