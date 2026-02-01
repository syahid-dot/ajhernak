<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/ra_kegiatan.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$kgt = $koneksi->kegiatan($_GET['kgt'], $_GET['kls']);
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
	table {
		display: block;
		width: 100em;
		max-width: 100%;
		position: relative;
	}

	/* activate the scrollbar on the table */
	#fixed-headers {
		border-collapse: collapse;
		width: 100%;
		height: 100%;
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
                <h5 class="card-title"><?php echo "Rekap Persentase Kegiatan $kgt[nama_kegiatan] Kelas $kgt[nama_kelas]"; ?></h5>
				</br>
				<h5><a href="ra_kegiatandetail.php?<?php echo "kgt=$_GET[kgt]&kls=$_GET[kls]"; ?>"><i class="fas fa-arrow-left"></i>Kembali</a></h5>			
              </div><!-- /.card-header -->			  
				<div class="card-body">				
					<table id="fixed-headers">
					<thead>
						<tr>
							<th width="5%">#</th>						
							<th width="50%">Nama</th>															
							<th width="10%">Pertemuan</th>
							<th width="5%">M</th>
							<th width="5%">S</th>
							<th width="5%">I</th>
							<th width="5%">A</th>
						</tr>
					</thead>
					<tbody>
							<?php
							$no=1;
							$total=0;
							$murid = $koneksi->murid($_GET['kgt'], $_GET['kls']);
							$jum = $koneksi->kegiatanjum($_GET['kgt'], $_GET['kls']);
							$pertemuan = isset($jum['jum']) ? ($jum['jum']) : '';
							if (is_array($murid) || is_object($murid))
							{
							foreach($murid as $row){
							$ck = $koneksi->muridck($_GET['kgt'], $_GET['kls'], $row['id_murid']);							
							$m = isset($ck['m']) ? ($ck['m']) : '';												
							$s = isset($ck['s']) ? ($ck['s']) : '';												
							$i = isset($ck['i']) ? ($ck['i']) : '';												
							$a = isset($ck['a']) ? ($ck['a']) : '';	
							$m = (int)$m;
							if((int)$m==0){
								$m = 0;
							}else{								
								$m = $m/$pertemuan*100;
								$m = round($m);
							}
							if((int)$s==0){
								$s = 0;
							}else{
								$s = $s/$pertemuan*100;
								$s = round($s);
							}
							if((int)$i==0){
								$i = 0;
							}else{
								$i = $i/$pertemuan*100;
								$i = round($i);
							}
							if((int)$a==0){
								$a = 0;
							}else{
								$a = $a/$pertemuan*100;
								$a = round($a);
							}
							?>
							<tr>
								<th><?php echo "$no"; ?></th>							  							  				 
								<th><?php echo "$row[nama_murid]"; ?></th>
								<td><?php echo "$pertemuan"; ?></td>						
								<td><?php echo "$m%"; ?></td>				  						  
								<td><?php echo "$s%"; ?></td>				  						  
								<td><?php echo "$i%"; ?></td>							  						  
								<td><?php echo "$a%"; ?></td>							  						  
							<?php
								$no++;
								}
							}
							?>
						</tbody>								
					</table>
					Rumus : </br>
					Total M : Total Jam X 100 = hasil%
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
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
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
function myFunction(x) {
 if (x.matches) { // Jika kueri media cocok
		$("#lp").hide();
  }
}
var x = window.matchMedia("(max-width: 400px)")
myFunction(x) // Panggil fungsi listener pada saat dijalankan
x.addListener(myFunction) // Lampirkan fungsi listener pada perubahan status
</script>
</body>
</html>

<?php
}else{
	header("location:../index.php");
}
?>