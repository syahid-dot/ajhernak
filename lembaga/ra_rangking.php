<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/ra_rangking.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$kelas = $koneksi->kelas($_SESSION['idlem']);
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
	/**select mapel kelas*/
	select{
		border-radius : 5px;
		background-color: white;
		box-shadow: 1px 1px 2px #00FFFF;
	}
	#ket{
		width:20%;
		height:30%;
	}
	#kelas{
		width:50%;
		height:30%;
	}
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
				<form action="" method="post">
				<select id="kelas" name="kelas">
					<option value="0">Semua Kelas</option>
					<?php																		
					foreach($kelas as $row){
					?>
						<option value="<?php echo "$row[id_kelas]"; ?>"><?php echo "$row[nama_kelas]"; ?></option>
					<?php
					}
					?>
				</select>
				<select id="ket" name="ket">
					<option value="m">M</option>						
					<option value="s">S</option>						
					<option value="i">I</option>						
					<option value="a">A</option>						
				</select>
				<button type="submit" class="btn btn-success btn-sm" name="pilih">Pilih</button>
				</form>
				</span></br>
              </div><!-- /.card-header -->
			<div class="card-body">						  
				<span style="color:blue">Peringkat 20 Besar Dihitung Berdasarkan Jumlah Jam</span></br>
				<?php
				if(isset($_POST['pilih'])){
				$rangking = $koneksi->rangking($_SESSION['idlem'], $_POST['kelas'], $_POST['ket']);
				?>				
					<table id="fixed-headers">
					<thead>
						<tr>
							<th style="width:5%;">#</th>
							<th style="width:45%;">Nama</th>
							<th style="width:45%;">Kelas</th>
							<th style="width:5%;"><?php echo "$_POST[ket]"; ?></th>	
						</tr>
					</thead>
					<tbody>
					<?php
					$no=1;					
					foreach($rangking as $row){				
					?>
						<tr>
							<td><?php echo "$no"; ?></td>							  
							<td><?php echo "$row[nama_murid]"; ?></td>							  
							<td><?php echo "$row[nama_kelas]"; ?></td>							  
							<td><?php echo "$row[jumlah]"; ?></td>							  													 
						</tr>
					<?php
					$no++;
					}
					?>
					</tbody>
					</table>
				<?php
				}else{
					$tampil = $koneksi->tampil($_SESSION['idlem']);
				?>
					<table id="fixed-headers">
					<thead>
						<tr>
							<th style="width:5%;">#</th>
							<th style="width:45%;">Nama</th>
							<th style="width:45%;">Kelas</th>
							<th style="width:5%;">a</th>							
					</thead>
					<tbody>
					<?php
					$no=1;					
					foreach($tampil as $row){				
					?>
						<tr>
							<td><?php echo "$no"; ?></td>							  
							<td><?php echo "$row[nama_murid]"; ?></td>							  
							<td><?php echo "$row[nama_kelas]"; ?></td>							  
							<td><?php echo "$row[jumlah]"; ?></td>							  													 
						</tr>
					<?php
					$no++;
					}
					?>
					</tbody>
					</table>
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
<script type="text/javascript">
$(document).ready(function(){
  $('#fixed-headers').scroll(function(ev) {
    /**
     * when the table scrolls, change header and row positions
     */
    $('thead th').css('transform', 'translateY(' + this.scrollTop + 'px)');
    $('tbody th').css('transform', 'translateX(' + this.scrollLeft + 'px)');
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