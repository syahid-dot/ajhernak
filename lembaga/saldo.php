<?php 
session_start();
include_once('proses/saldo.php');
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$saldo = $koneksi->tampil($_SESSION['idlem']);	
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>Sistem Informasi Pendidikan</title>
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
  <!-- Kalender -->
  <link rel="stylesheet" href="../plugins/kalender/zabuto_calendar.min.css">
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
              <li class="breadcrumb-item active">Saldo</li>
            </ol>            
          </div><!-- /.col -->        
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">        
        <div class="row">
          <!-- Left col -->
          <section class="col-lg-12">
            <!-- Custom tabs (Charts with tabs)-->
            <div class="card">
              <div class="card-header">
                               
              </div><!-- /.card-header -->
              <div class="card-body">
					<table class="table table-bordered table-striped">
					<thead>
						<tr>
							<th>#</th>
							<th>Tanggal</th>
							<th>Keterangan</th>
							<th>Masuk</th>
							<th>Keluar</th>							
							<th>Saldo</th>
						</tr>
					</thead>
					<tbody>
					<?php
					$no=1;
					if (is_array($saldo) || is_object($saldo))
					{
					$total=0;
					foreach($saldo as $tmp){
					if($tmp['id_masuk']!=0){
						$total = $total + $tmp['nominal'];
					?>
						<tr>
							<td><?php echo "$no"; ?></td>
							<td><?php echo "$tmp[tanggal]"; ?></td>
							<td><?php echo "$tmp[keterangan]"; ?></td>
							<td><?php echo "Rp " . number_format($tmp['nominal'],0,',','.'); ?></td>
							<td></td>
							<td><?php echo "Rp " . number_format($total,0,',','.'); ?></td>
						</tr>
					<?php
					}else{
						$total = $total - $tmp['nominal'];
					?>
						<tr>
							<td><?php echo "$no"; ?></td>
							<td><?php echo "$tmp[tanggal]"; ?></td>
							<td><?php echo "$tmp[keterangan]"; ?></td>
							<td></td>
							<td><?php echo "Rp " . number_format($tmp['nominal'],0,',','.'); ?></td>							
							<td><?php echo "Rp " . number_format($total,0,',','.'); ?></td>
						</tr>
					<?php
					}
					$no++;
						}
					}
					?>
					</tbody>
					</table>
              </div><!-- /.card-body -->
            </div>
            <!-- /.card -->                        
          </section>
          <!-- /.Left col -->          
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
<!-- Kalender -->
<script src="../plugins/kalender/zabuto_calendar.min.js"></script>
<!-- AdminLTE App -->
<script src="../dist/js/adminlte.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script>
  $.widget.bridge('uibutton', $.ui.button);
  
  $(document).ready(function () {
  $("#calendar").zabuto_calendar({
    header_format: '[month] // [year]',
    week_starts: 'sunday',
    show_days: true,
    today_markup: '<span class="badge bg-primary">[day]</span>',
    navigation_markup: {
        prev: '<i class="fas fa-chevron-circle-left"></i>',
        next: '<i class="fas fa-chevron-circle-right"></i>'
      },
	language: 'id'
  });
});
</script>
</body>
</html>

<?php
}else{
	header("location:../index.php");
}
?>