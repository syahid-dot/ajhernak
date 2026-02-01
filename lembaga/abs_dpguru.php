<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/abs_dpguru.php');
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$tgl = date("Y-m-d");
$akun = $koneksi->dashboard($_SESSION['idguru']);
$absen = $koneksi->absen($_SESSION['idguru'], $tgl);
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
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="../dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
  </div>

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <span class="nav-link">AJHERNAK</span>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
	<!-- tombol fullscreen -->
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>	
    </ul>
  </nav>
  <!-- /.navbar -->

<?php include "menu.php"; ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-12">
			<ol class="breadcrumb float-sm-left">
              <li class="breadcrumb-item"><a href="#">Ajhernak</a></li>
              <li class="breadcrumb-item active">Absensi Kedatangan</li>
            </ol>            
          </div><!-- /.col -->        
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">       
        <!-- Main row -->
        <div class="row">
          <!-- Left col -->
          <section class="col-lg-6">
		  <div class="card">
			<div class="card-header">
				<h3 class="card-title">
				  <i class="fas fa-user-check mr-1"></i>
				  Biodata
				</h3>                
			</div><!-- /.card-header -->
			<div class="card-body">
				<div class="tab-content p-0">
				<span id="animasi" style="display:none; position:fixed;"><img src="animasi.gif" width="50px"/></span>
				<?php
					echo "
						<p>Nama : $_SESSION[nama]</p>					
						<p>Lembaga : $akun[lembaga]</p>					
					";					
					$datang = isset($absen['datang']) ? ($absen['datang']) : '';
					$pulang = isset($absen['pulang']) ? ($absen['pulang']) : '';
					if(($datang=="") and ($pulang=="")){
						echo "<p>Jam Datang : <span id='waktu'></span></p>";
						echo "<input type='hidden' id='status' value='dguru'>";
						echo "<input type='hidden' id='bektoh'>";					
						echo "<button' class='btn btn-primary' id='datang'><i class='fas fa-user'></i>Absen Datang</button>";
					}
					else if(($datang!="") and ($pulang=="")){
						echo "<p>Jam Pulang : <span id='waktu'></span></p>";
						echo "<input type='hidden' id='status' value='pguru'>";
						echo "<input type='hidden' id='bektoh'>";					
						echo "<button' class='btn btn-warning' id='pulang'><i class='fas fa-user'></i>Absen Pulang</button>";
					}
					else{
						echo "<p>Jam Datang : $absen[datang]</p>";
						echo "<p>Jam Pulang : $absen[pulang]</p>";
					}
				?>
				</div>
			</div><!-- /.card-body -->			
			</div>
          </section>
          <!-- /.Left col -->
          <section class="col-lg-6">           
            <!-- Calendar -->
            <div class="card">
              <div class="card-header border-0">
                <h3 class="card-title">
                  <i class="far fa-calendar-alt"></i>
                  Catatan
                </h3>                
              </div>
              <!-- /.card-header -->
              <div class="card-body pt-0">
                <h6><a href="abs_dpraguru.php"><i class="fas fa-info-circle"></i>Rekap Datang Pulang</a></h6>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </section>
          <!-- right col -->		  
        </div>
        <!-- /.row (main row) -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
<?php include "footer.php"; ?>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="../plugins/js/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="../plugins/js/jquery-ui.min.js"></script>
<!-- AdminLTE App -->
<script src="../dist/js/adminlte.js"></script>
<script>
$("#pesan").fadeOut(3000);
window.setTimeout("waktu()", 1000);
function waktu() {
	var waktu = new Date();
	setTimeout("waktu()", 1000);
	var jam = waktu.getHours();
	var menit = waktu.getMinutes();
	var detik = waktu.getSeconds();
	var bektoh = jam+":"+menit+":"+detik;
	$("#bektoh").val(bektoh);
	$("#waktu").html(bektoh);
}
$(document).ready(function(){
	$("#datang").click(function(){
		$("#animasi").show();
		var bektoh = $("#bektoh").val();
		var status = $("#status").val();
		$.ajax({
			url : "abs_dpcrud.php",
			method : "POST",
			data : 'datang='+bektoh+'&status='+status,
			success: function(data){
				$("#animasi").hide();
				window.location = "abs_dpguru.php"
			}
		})
	})
	$("#pulang").click(function(){
		$("#animasi").show();
		var bektoh = $("#bektoh").val();
		var status = $("#status").val();
		$.ajax({
			url : "abs_dpcrud.php",
			method : "POST",
			data : 'pulang='+bektoh+'&status='+status,
			success: function(data){
				$("#animasi").hide();
				window.location = "abs_dpguru.php"
			}
		})
	})
})
</script>
</body>
</html>

<?php
}else{
	header("location:../index.php");
}
?>