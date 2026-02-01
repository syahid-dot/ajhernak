<?php 
session_start();
include_once('proses/absensi.php');
$user = new database();
if(isset($_SESSION['admin']))
{
$tgl = date("Y-m-d");
$tampil = $user->tampilhariini($_SESSION['sekolah'], $tgl);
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
        <span class="nav-link">ADMINISTRATOR</span>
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
              <li class="breadcrumb-item"><a href="#">Administrator</a></li>
              <li class="breadcrumb-item active">Data Absensi</li>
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
          <section class="col-lg-10 connectedSortable">
            <!-- Custom tabs (Charts with tabs)-->
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">                  
                  Absensi Hari Ini
                </h3> 
              </div><!-- /.card-header -->
              <div class="card-body">
					<table class="table table-bordered table-striped">
					<thead>
						<tr>
							<th>#</th>
							<th>Tanggal</th>
							<th>Jam Ke</th>
							<th>Nama Mapel</th>
							<th>Kelas</th>
							<th>Ket</th>
						</tr>
					</thead>
					<tbody>
					<?php
					$no=1; $ket;
					if (is_array($tampil) || is_object($tampil))
					{
					foreach($tampil as $row){					
					?>
						<tr>
							<td><?php echo "$no"; ?></td>											
							<td><?php echo "$row[tgl_absen_mapel]"; ?></td>
							<td><?php echo "$row[nama_jam]"; ?></td>
							<td><?php echo "$row[nama_mapel]"; ?></td>						
							<td><?php echo "$row[nama_kelas]"; ?></td>						
							<td><?php echo "$row[status]"; ?></td>													
						</tr>
					<?php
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
		 <!-- right col (We are only adding the ID to make the widgets sortable)-->
          <section class="col-lg-2">           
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
                <h6><a href="absensiinfo.php">History Absensi</a></h6>
                <h6><a href="#">Rekap Absensi</a></h6>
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
<!-- bootstrap -->
<script src="../plugins/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="../dist/js/adminlte.js"></script>
</body>
</html>

<?php
}else{
	header("location:index.php");
}
?>