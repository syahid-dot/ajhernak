<?php 
session_start();
include_once('db_connect.php');
$user = new database();

$msg="";
$akun="";
//is_login bernilai true, atau browser tidak di tutup 
if(isset($_SESSION['is_login']))
{
	header("location:lembaga/index.php");	
}
 
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $login = $user->login($_POST['user'], $_POST['pass']);
    if ($login)
    {
        // Login Success
		header("location:lembaga/index.php");      
    }
    else
    {
        // Login Failed
		$akun = $_POST['user'];
        $msg= 'Username / password Salah';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Informasi Pendidikan</title>
  
  <link rel="manifest" href="/manifest.json">
  <meta name="theme-color" content="#007bff"/>
  <!-- iOS -->
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black">
<meta name="apple-mobile-web-app-title" content="Ajhernak">
<link rel="apple-touch-icon" href="images/icon-192x192.png">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">  
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <!-- /.login-logo -->
  <?php
	echo "<b style='color:red'>$msg</b>";
  ?>
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
		<b class="h1">AJHERNAK</b>
    </div>
    <div class="card-body">
      <p class="login-box-msg">Silahkan Login</p>

      <form action="" method="post">
        <div class="input-group mb-3">
          <input type="text" class="form-control" name="user" placeholder="Username" value="<?php echo "$akun"; ?>" autocomplete="off" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>		
        </div>
        <div class="input-group mb-3">
          <input type="password" class="form-control" name="pass" placeholder="Password" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>		
        <div class="row">
          <div class="col-4">            
            <label for="remember">
            </label>
          </div>
          <!-- /.col -->
          <div class="col-4">
            <a href="daftar.php" class="btn btn-warning btn-block">Daftar</a>
          </div>
          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
          </div>
          <!-- /.col -->
        </div>
      </form>
	  
    </div>
    <!-- /.card-body -->
  </div>
  <!-- /.card -->
</div>
<!-- /.login-box -->
<script>
if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => {
    navigator.serviceWorker.register('/service-worker.js')
      .then(registration => {
        console.log('Service Worker terdaftar dengan sukses:', registration);
      })
      .catch(error => {
        console.log('Pendaftaran Service Worker gagal:', error);
      });
  });
}

</script>

</body>
</html>
