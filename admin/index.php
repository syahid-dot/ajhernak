<?php 
session_start();
include_once('db_connect.php');
$user = new database();

$msg="";
$akun="";
//is_login bernilai true, atau browser tidak di tutup 
if(isset($_SESSION['admin']))
{
	header("location:dashboard.php");
}
 
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $login = $user->login($_POST['user'], $_POST['pass']);
    if ($login)
    {
        header("location:dashboard.php");        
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
  
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">  
  <!-- Theme style -->
  <link rel="stylesheet" href="../dist/css/adminlte.min.css">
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
            <!--<label for="remember">
				<a href="reset.php" class="btn btn-danger btn-block">Reset</a>
            </label>-->
          </div>
		  <div class="col-4">            
            <label for="remember">
				<a href="" class="btn btn-warning btn-block">Batal</a>
            </label>
          </div>
          <!-- /.col -->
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
</body>
</html>
