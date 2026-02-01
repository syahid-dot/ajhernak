<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/ra_mengajar.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$bulan = $koneksi->bulan();
$kelas = $koneksi->kelas($_SESSION['idguru']);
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
	#bulan{
		width:30%;
		height:30%;
	}
	#kelas{
		width:40%;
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
				<select id="bulan" name="bulan">
					<?php																		
					foreach($bulan as $rows){
					?>
						<option value="<?php echo "$rows[id_bulan]_$rows[english]_$rows[nama_pan]"; ?>"><?php echo "$rows[nama_pan]"; ?></option>
					<?php
					}
					?>						
				</select>
				<select id="kelas" name="kelas">
					<?php																		
					foreach($kelas as $row){
					?>
						<option value="<?php echo "$row[id_kelas]#$row[nama_kelas]"; ?>"><?php echo "$row[nama_kelas]"; ?></option>
					<?php
					}
					?>						
				</select>
				<button type="submit" class="btn btn-success btn-sm" name="pilih">Pilih</button>
				</form>
				
              </div><!-- /.card-header -->
			<div class="card-body">						  
				<?php
				if(isset($_POST['pilih'])){
				$tmp = explode("_", $_POST['bulan']);			
				$kls = explode("#", $_POST['kelas']);			
				$mengajar = $koneksi->mengajarkelas1($tmp[1], $kls[0]);	
				?>				
					<table id="fixed-headers">
					<thead>
						<tr>
							<th style="width:50%;" colspan="9"><?php echo "Kelas : $kls[1] / Bulan : $tmp[2]"; ?></th>							
							<th rowspan="3" style="width:10%;">Keterangan</th>
						</tr>						
						<tr>
							<th rowspan="2" style="width:5%;">Tanggal</th>				
							<th colspan="4" style="width:25%;">Mengajar</th>			
							<th colspan="4" style="width:10%;">Kehadiran</th>							
						</tr>
						<tr>
							<th>Hari</th>			
							<th>Jam</th>			
							<th>Guru</th>						
							<th>Mapel</th>				
							<th>M</th>				
							<th>S</th>				
							<th>I</th>				
							<th>A</th>				
						</tr>
					</thead>
					<tbody>				
						<?php
						$daftar_hari = array( 'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu' );
						foreach($mengajar as $mgr){
						$jum = $koneksi->jamjum1($mgr['tgl_absen_mapel'], $kls[0]);
						$jam = $koneksi->jam1($mgr['tgl_absen_mapel'], $kls[0]);
						$namahari = date('l', strtotime($mgr['tgl_absen_mapel']));
						$n=1;
						foreach($jam as $jm){
						if($n==1){
						?>
						<tr>							
							<td rowspan="<?php echo "$jum[jml]"; ?>"><?php echo "$mgr[tgl_absen_mapel]"; ?></td>
							<td rowspan="<?php echo "$jum[jml]"; ?>"><?php echo $daftar_hari[$namahari]; ?></td>
							<td><?php echo "$jm[nama_jam]"; ?></td>
							<td><?php echo "$jm[nama_guru]"; ?></td>
							<td><?php echo "$jm[nama_mapel]"; ?></td>
							<td><?php if($jm['status']=='m'){ echo "<i class='fas fa-check'></i>"; }else{ echo ""; } ?></td>
							<td><?php if($jm['status']=='s'){ echo "<i class='fas fa-check'></i>"; }else{ echo ""; } ?></td>
							<td><?php if($jm['status']=='i'){ echo "<i class='fas fa-check'></i>"; }else{ echo ""; } ?></td>
							<td><?php if($jm['status']=='a'){ echo "<i class='fas fa-check'></i>"; }else{ echo ""; } ?></td>
							<td><?php echo "$jm[keterangan]"; ?></td>
						</tr>
					<?php
						}else{
					?>
						<tr>							
							<td><?php echo "$jm[nama_jam]"; ?></td>
							<td><?php echo "$jm[nama_guru]"; ?></td>
							<td><?php echo "$jm[nama_mapel]"; ?></td>
							<td><?php if($jm['status']=='m'){ echo "<i class='fas fa-check'></i>"; }else{ echo ""; } ?></td>
							<td><?php if($jm['status']=='s'){ echo "<i class='fas fa-check'></i>"; }else{ echo ""; } ?></td>
							<td><?php if($jm['status']=='i'){ echo "<i class='fas fa-check'></i>"; }else{ echo ""; } ?></td>
							<td><?php if($jm['status']=='a'){ echo "<i class='fas fa-check'></i>"; }else{ echo ""; } ?></td>
							<td><?php echo "$jm[keterangan]"; ?></td>
						</tr>					
					<?php
						}
						$n++;
						}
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