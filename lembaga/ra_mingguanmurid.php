<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/ra_mingguan.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$akhir = date('Y-m-d', strtotime("-1 day", strtotime(date("Y-m-d"))));							
$awal =  date('Y-m-d', time() - (60 * 60 * 24 * 7));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>Sistem Informasi Pendidikan</title>
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../dist/css/adminlte.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../dist/css/bootstrap-4.min.css">
  <style type="text/css">

	/* activate the scrollbar on the table */
	#fixed-headers {
		border-collapse: collapse;
		width: 100%;
		display: block; 
		overflow: auto; 
	}
	/* force the cells to be at the same size*/
	#fixed-headers td {
		padding: 0 1em !important; 
		border: 1px solid #eee  !important;
		border: 1px solid #000000  !important;
	}
	#fixed-headers thead th {
		border: 1px solid #000000  !important;
		text-align: center;
		background: #E0FFFF;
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
        <!-- Main row -->
        <div class="row">
          <!-- Left col -->
          <section class="col-lg-12">
            <!-- Custom tabs (Charts with tabs)-->
            <div class="card">
              <div class="card-header">                
				<h5><a href="ra_mingguan.php"><i class="fas fa-arrow-left"></i>Kembali</a></h5>
              </div><!-- /.card-header -->
              <div class="card-body">
				<h5 class="card-title">Rekap Mingguan(<?php echo "$awal - $akhir"; ?>)</h5>  
				</br>
				<?php
				$murid = $koneksi->murid($_GET['id']);
				echo "Nama : $murid[nama_murid]</br> Kelas : $_GET[kls]";							
				$mapel = $koneksi->mapel($_GET['id'], $awal, $akhir);
				foreach($mapel as $mpl){
					$jumtgl = $koneksi->muridjum($_GET['id'], $mpl['id_mapel'], $awal, $akhir);
					$ck = $koneksi->muridtotal($_GET['id'], $mpl['id_mapel'], $awal, $akhir);
					$m = isset($ck['m']) ? ($ck['m']) : '';												
					$s = isset($ck['s']) ? ($ck['s']) : '';												
					$i = isset($ck['i']) ? ($ck['i']) : '';												
					$a = isset($ck['a']) ? ($ck['a']) : '';
				?>
					<table id="fixed-headers">
					<thead>
						<tr>
							<th style="width:5%;" rowspan="2">#</th>
							<th style="width:25%;" rowspan="2">Mapel</th>
							<th style="width:5%;" rowspan="2">Jumlah</th>
							<th style="width:10%;" colspan="<?php echo "$jumtgl[jml]"; ?>">Tanggal</th>
							<th style="width:10%;" rowspan="2">S</th>							
							<th style="width:10%;" rowspan="2">I</th>							
							<th style="width:10%;" rowspan="2">A</th>							
						</tr>
						<tr>
						<?php
						$nox=0; $tglx = [];
						$tanggal = $koneksi->muridtanggal($_GET['id'], $mpl['id_mapel'], $awal, $akhir);
						foreach($tanggal as $row){
						$tglx[$nox] = $row['tgl_absen_mapel'];
						$date = explode("-", $row['tgl_absen_mapel']);
						?>
							<th><?php echo "$date[2]-$date[1]"; ?></th>
						<?php
							$nox++;
						}
						?>
						</tr>
					</thead>
					<tbody>					
						<tr>
							<td><?php echo "1"; ?></td>							  
							<td><?php echo "$mpl[nama_mapel]"; ?></td>						  
							<td><?php echo "$ck[tm]"; ?></td>
						<?php
						for($j=0; $j<count($tglx); $j++){
						echo "<td>";
							$ckx = $koneksi->muridck($_GET['id'], $mpl['id_mapel'], $tglx[$j]);
								foreach($ckx as $ckk){
									echo "$ckk[ck],";
								}							
						echo "</td>";
						}
						?>
							<td><?php echo "$s"; ?></td>														  						
							<td><?php echo "$i"; ?></td>														  						
							<td><?php echo "$a"; ?></td>														  						
						</tr>					
					</tbody>
					</table>
					</br>
					<?php
					}
					?>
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
<!-- bootstrap -->
<script src="../plugins/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="../dist/js/adminlte.js"></script>
</body>
</html>

<?php
}else{
	header("location:../index.php");
}
?>