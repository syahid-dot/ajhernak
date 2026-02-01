<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/dashboard.php');
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$hr = date("w");
$hr = $hr+1;
$akun = $koneksi->dashboard($_SESSION['idguru']);
$jabatan = $koneksi->jabatan($_SESSION['idguru']);
$jadwal = $koneksi->jadwal($_SESSION['idguru'], $hr);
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
  <style type="text/css">

	/* activate the scrollbar on the table */
	#fixed-headers {
		border-collapse: collapse;
		width: 100%;
		height: 500px; 
		display: block; 
		overflow: auto; 
	}
	/* force the cells to be at the same size*/
	#fixed-headers td {
		padding: 0 1em !important; 
		border: 1px solid #eee  !important;
		border: 1px solid #000000  !important;
	}
	#fixed-headers thead {		
		transform: translateZ(0);
	}
	#fixed-headers thead th {
		border: 1px solid #000000  !important;
		text-align: center;
		background: #E0FFFF;
	}
	#fixed-headers tbody th {		
		color: blue;
		background: #FFE4E1;
		border: 1px solid #000000  !important;
		font-weight:normal;
		text-align: left;
		transform: translateZ(0);
	}
  </style>  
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
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>            
          </div><!-- /.col -->        
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="card">
		  <div class="card-header">
			<h3 class="card-title">
			  <i class="fas fa-user-check mr-1"></i>
			  Biodata
			</h3>                
		  </div><!-- /.card-header -->
		  <div class="card-body">
			<div class="tab-content p-0">
			<?php
				echo "
					<p>$_SESSION[nama]</p>					
					<p>$akun[lembaga]</p>					
				";
				if (is_array($jabatan) || is_object($jabatan)){
					foreach($jabatan as $jbt){
						echo "<p>$jbt[nama_jbt]</p>";
					}
				}
			?>
			</div>
		  </div><!-- /.card-body -->
		</div>
		<!-- /.card -->  
        <!-- Main row -->
        <div class="row">
          <!-- Left col -->
          <section class="col-lg-12">
		  <div class="card card-body">
			<div class="tab-content p-0">
				<p>Jadwal Mengajar Hari ini</p>
					<table id="fixed-headers">
					<thead>
						<tr align="center">
							<th width="5%">#</th>
							<th width="40%">Mapel</th>
							<th width="20%">Kelas</th>							
							<th width="20%">Jam & Waktu</th>
							<th width="25%">Keterangan</th>
						</tr>						
					</thead>
					<tbody>
					<?php
					$no=1;
					$tgl = date("Y-m-d");
					if (is_array($jadwal) || is_object($jadwal))
					{
					foreach($jadwal as $jdw){
					$murid = $koneksi->jummurid($jdw['id_kelas']);
					$absen = $koneksi->jumabsen($jdw['id_kelas'], $jdw['id_mapel'], $tgl);
					?>
						<tr>
							<td><?php echo "$no"; ?></td>
							<td><?php echo "$jdw[nama_mapel]"; ?></td>
							<td><?php echo "$jdw[nama_kelas]"; ?></td>
							<td>
								<?php
								$awal = $koneksi->jamawal($_SESSION['idguru'], $jdw['id_kelas'], $jdw['id_mapel'], $hr);
								$akhir = $koneksi->jamakhir($_SESSION['idguru'], $jdw['id_kelas'], $jdw['id_mapel'], $hr);
							if($awal['nama_jam']==$akhir['nama_jam']){
								echo "$awal[nama_jam]</br>$awal[jam_awal]s/d $akhir[jam_akhir]";
							}else{
								echo "$awal[nama_jam] - $akhir[nama_jam]</br>$awal[jam_awal]s/d $akhir[jam_akhir]";
							}
								?>
							</td>
							<td><?php if($murid['jml']==$absen['jum']){ echo "Sudah Absen"; }else{ echo "Belum Absen"; } ?></td>
						</tr>
					<?php
						$no++;
						}
					}
					?>
					</tbody>
					</table>				
				</div>
			</div>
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
<!-- AdminLTE App -->
<script src="../dist/js/adminlte.js"></script>
</body>
</html>

<?php
}else{
	header("location:../index.php");
}
?>