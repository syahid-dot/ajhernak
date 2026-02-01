<?php
$BOT_TOKEN = "8546791494:AAEdOKyac-VRZjX5lMpn_gB6lIj2lOYOmHk";
$CHAT_ID  = "8482287999";
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "ajhernak");
if ($conn->connect_error) {
    echo json_encode(["status"=>"error","message"=>"Koneksi database gagal"]);
    exit;
}

function kirimTelegram($token, $chat_id, $pesan){
    $url = "https://api.telegram.org/bot{$token}/sendMessage";
    $data = [
        'chat_id' => $chat_id,
        'text' => $pesan,
        'parse_mode' => 'HTML'
    ];

    $context = stream_context_create([
        'http' => [
            'method'  => 'POST',
            'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => http_build_query($data)
        ]
    ]);

    file_get_contents($url, false, $context);
}

$depan    = trim($_POST['depan'] ?? '');
$belakang = trim($_POST['belakang'] ?? '');
$nama  = $depan . ' ' . $belakang;
$user    = trim($_POST['user'] ?? '');
$password = $_POST['password'] ?? '';
$nomor    = trim($_POST['nomor'] ?? '');
$panjang  = trim($_POST['panjang'] ?? '');
$pendek   = trim($_POST['pendek'] ?? '');
$lama     = intval($_POST['lama'] ?? 0);
$ket = 0;
$level = 0;

// validasi
if(!$depan || !$user || !$password){
    echo json_encode(["status"=>"error","message"=>"Data wajib diisi"]);
    exit;
}

if(strlen($password) < 6){
    echo json_encode(["status"=>"error","message"=>"Password minimal 6 karakter"]);
    exit;
}

// cek user
$cek = $conn->prepare("SELECT id_users FROM tbl_users WHERE username=?");
$cek->bind_param("s", $user);
$cek->execute();
$cek->store_result();

if($cek->num_rows > 0){
    echo json_encode(["status"=>"error","message"=>"Username sudah terdaftar"]);
    exit;
}

// hash password
$hash = password_hash($password, PASSWORD_DEFAULT);

// simpan lembaga
$stmt = $conn->prepare("INSERT INTO lembaga(nama_lembaga, nama_pendek, lamapendidikan, nohp, ket)VALUES (?,?,?,?,?)");
$stmt->bind_param("ssisi",$panjang, $pendek, $lama, $nomor, $ket);
$stmt->execute();
$id_terakhir = $stmt->insert_id;

// simpan user
$stmt = $conn->prepare("INSERT INTO tbl_users(id_lembaga, nama_users, username, password, level)VALUES (?,?,?,?,?)");
$stmt->bind_param("isssi",$id_terakhir, $nama, $user, $hash, $level);

if($stmt->execute()){

    $pesan = "
<b>PENDAFTARAN BARU</b>

Nama      : $nama
Username  : $user
Lembaga   : $panjang
No HP     : $nomor
Lama      : $lama Tahun
";

    kirimTelegram($BOT_TOKEN, $CHAT_ID, $pesan);

    echo json_encode([
        "status"=>"success",
        "message"=>"Pendaftaran berhasil, Silahkan Login, Kalau Ada Kendala Hub Kami"
    ]);

}else{
    echo json_encode(["status"=>"error","message"=>"Gagal menyimpan data"]);
}

$stmt->close();
$conn->close();
