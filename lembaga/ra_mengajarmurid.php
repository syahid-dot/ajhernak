<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/ra_mengajar.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$mapel = $koneksi->mengajarmapel($_GET['mpl']);
$kelas = $koneksi->mengajarkelas($_GET['kls']);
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
                <h5 class="card-title"><?php echo "Rekap Absensi Kelas $kelas[nama_kelas] Mapel $mapel[nama_mapel]"; ?></h5>
				</br>
				<h5><a href="ra_mengajar.php"><i class="fas fa-arrow-left"></i>Kembali</a></h5>	
              </div><!-- /.card-header -->			  
				<div class="card-body">
				<a href="#" data-id="../admin/tmp/smk.jpg" class="btn btn-warning cetak">Cetak</a>
				<a href="ra_mengajarexport.php?<?php echo "exp=murid&mpl=$_GET[mpl]&kls=$_GET[kls]"; ?>" class="btn btn-success">Export</a>
				<input type="hidden" id="mpl" value="<?php echo "$_GET[mpl]"; ?>">
				<input type="hidden" id="kls" value="<?php echo "$_GET[kls]"; ?>">
					<table id="fixed-headers">
					<thead>
						<tr>
							<th rowspan="3">#</th>						
							<th rowspan="3">Nama</th>	
							<th>Bulan</th>
						<?php						
						$bulan = $koneksi->mengajarmuridbulan($_GET['mpl'], $_GET['kls']);
						$murid = $koneksi->mengajarmurid($_GET['mpl'], $_GET['kls']);
						$no=0; $bln = [];
						if (is_array($bulan) || is_object($bulan))
						{
						foreach($bulan as $row){
						$x=0;
							$cekbulan = $koneksi->mengajarmuridcekbulan($row['bulan'], $_GET['mpl'], $_GET['kls']);
							$bln[$no] = $row['bulan'];
						foreach($cekbulan as $cek){
							$x = $x + $cek['jum'];
						}
						?>
							<th colspan="<?php echo "$x"; ?>"><?php echo "$row[nama_pan]"; ?></th>
						<?php
						$no++;
							}
						}
						?>
							<th rowspan="2" colspan="6">Rekap</th>
						</tr>											
						<tr>
							<th>Tanggal</th>
						<?php
						$no=0; $tglx = [];
						for($i=0; $i<count($bln); $i++){
							$tanggal = $koneksi->mengajarmuridtanggal($bln[$i], $_GET['mpl'], $_GET['kls']);
							foreach($tanggal as $row){
							$tglx[$no] = $row['tgl_absen_mapel'];
							$date = explode("-", $row['tgl_absen_mapel']);
							$cektanggal = $koneksi->mengajarmuridcektanggal($row['tgl_absen_mapel'], $_GET['mpl'], $_GET['kls']);							
						?>
							<th colspan="<?php echo "$cektanggal[jml]"; ?>"><?php echo "$date[2]"; ?></th>
						<?php
							$no++;
							}						
						}
						?>							
						</tr>
						<tr>
							<th>Jam</th>
						<?php
						$no=0;
						for($i=0; $i<count($tglx); $i++){						
							$jam = $koneksi->mengajarmuridjam($tglx[$no], $_GET['mpl'], $_GET['kls']);
							foreach($jam as $row){
							$y = substr($row['nama_jam'],7,3);						
						?>
							<th><?php echo "$y"; ?></th>
						<?php
							}
						$no++;
						}
						?>						
							<th>Total Jam</th>
							<th>M</th>
							<th>S</th>
							<th>I</th>
							<th>A</th>
							<th>%</th>														
						</tr>
					</thead>
					<tbody>
							<?php
							$no=1;
							$total=0;
							$tgly = $koneksi->mengajartgl($_GET['mpl'], $_GET['kls']);
							if (is_array($tgly) || is_object($tgly))
							{
								foreach($tgly as $tgle){
									$jum = $koneksi->mengajarjam($tgle['tgl_absen_mapel'], $_GET['mpl'], $_GET['kls']);
									$total = $total + $jum['jml'];
								}
							}
							$total = isset($total) ? ($total) : '';	
							if (is_array($murid) || is_object($murid))
							{
							foreach($murid as $row){							
							?>
							<tr>
								<th><?php echo "$no"; ?></th>							  							  				 
								<th><?php echo "$row[nama_murid]"; ?></th>
								<td></td>
							<?php
							$nox=0;
							for($i=0; $i<count($tglx); $i++){						
							$jam = $koneksi->mengajarmuridjam($tglx[$nox], $_GET['mpl'], $_GET['kls']);
							foreach($jam as $rows){
							$ckx = $koneksi->mengajarmuridck($row['id_murid'], $rows['jamke'], $tglx[$nox], $_GET['mpl']);
							?>
								<td><?php echo "$ckx[ck]"; ?></td>
							<?php
								}
							$nox++;
							}
							$ck = $koneksi->mengajarmuridtotal($row['id_murid'], $_GET['mpl']);							
							$m = isset($ck['m']) ? ($ck['m']) : '';												
							$s = isset($ck['s']) ? ($ck['s']) : '';												
							$i = isset($ck['i']) ? ($ck['i']) : '';												
							$a = isset($ck['a']) ? ($ck['a']) : '';	
							$m = (int)$m;
							if($m==0){
								$persen = 0;
							}else{
								$persen = $m/(int)$total* 100;
								$persen = round($persen);
							}
							?>
								<td><?php echo "$total"; ?></td>
								<td><?php echo "$m"; ?></td>				  						  
								<td><?php echo "$s"; ?></td>				  						  
								<td><?php echo "$i"; ?></td>							  						  
								<td><?php echo "$a"; ?></td>							  						  
								<td><?php echo "$persen%"; ?></td>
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
$(".cetak").click(function() {
var mpl = $("#mpl").val();
var kls = $("#kls").val();
var rowid = $(this).data('id');
var image = new Image();
	image.src = rowid;
	$.ajax({
		url : "ra_mengajarmuridcetak.php?mpl="+mpl+"&kls="+kls,
		method : "POST",
		data : {"id":rowid},
		success: function(data){
			printWindow = window.open('');
			printWindow.document.write(data);
			printWindow.print();		
			printWindow.close();
		}
	});
})
function myFunction(x) {
 if (x.matches) { // Jika kueri media cocok/corak tak berfungsi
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