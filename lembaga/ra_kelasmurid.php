<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/ra_kelas.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$kelas = $koneksi->muridkelas($_GET['kls']);
$bulan = $koneksi->muridbulan($_GET['kls'], $_GET['bln']);
$murid = $koneksi->murid($_GET['kls']);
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
				<h5><a href="ra_kelasbulan.php?<?php echo "kls=$_GET[kls]"; ?>"><i class="fas fa-arrow-left"></i>Kembali</a></h5>
              </div><!-- /.card-header -->			  
				<div class="card-body">
				<a href="#" data-id="../admin/tmp/smk.jpg" class="btn btn-warning cetak">Cetak</a>
				<a href="ra_kelasexport.php?<?php echo "exp=murid&kls=$_GET[kls]&bln=$_GET[bln]"; ?>" class="btn btn-success">Export</a></br>
				<h5 class="card-title"><?php echo "Rekap Perbulan Absensi Kelas $kelas[nama_kelas]"; ?></h5>
				<?php				
				$cekbulan = $koneksi->muridcekbulan($bulan['bulan'], $_GET['kls']);
				$x = $cekbulan['jml'];
				?>
				<input type="hidden" id="kls" value="<?php echo "$_GET[kls]"; ?>">
				<input type="hidden" id="bln" value="<?php echo "$_GET[bln]"; ?>">
				<table id="fixed-headers">
					<thead>
						<tr>
							<th rowspan="2">#</th>						
							<th rowspan="2">Nama</th>	
							<th>Bulan</th>
							<th colspan="<?php echo "$x"; ?>"><?php echo "$bulan[nama_pan]"; ?></th>						
							<th colspan="2">Total</th>
							<th colspan="5">Rekap</th>
						</tr>											
						<tr>
							<th>Tanggal</th>
						<?php
						$no=0; $tglx = [];
						$tanggal = $koneksi->muridtanggal($bulan['bulan'], $_GET['kls']);
						foreach($tanggal as $row){
						$tglx[$no] = $row['tgl_absen_mapel'];
						$date = explode("-", $row['tgl_absen_mapel']);
						?>
							<th><?php echo "$date[2]"; ?></th>
						<?php
							$no++;
						}						
						?>
							<th>Jam</th>
							<th>Hari</th>
							<th>M</th>
							<th>S</th>
							<th>I</th>
							<th>A</th>
							<th>%</th>
						</tr>					
					</thead>
					<tbody>
							<?php
							$noz=1;													
							if (is_array($murid) || is_object($murid))
							{
							foreach($murid as $row){							
							?>
							<tr>
								<th><?php echo "$noz"; ?></th>							  							  				 
								<th><?php echo "$row[nama_murid]"; ?></th>
								<td></td>
								<?php
								$y=0; $total=0;
								for($j=0; $j<count($tglx); $j++){
								echo "<td>";
									$ckx = $koneksi->muridck($row['id_murid'], $tglx[$j]);
										foreach($ckx as $ckk){
											echo "$ckk[ck],";
										}
									$jum = $koneksi->jam($tglx[$j], $_GET['kls']);
									$total = $total + $jum['jml'];
								$y = isset($total) ? ($total) : '';
								echo "</td>";
								}
								$ck = $koneksi->muridtotal($row['id_murid'], $bulan['bulan']);							
								$m = isset($ck['m']) ? ($ck['m']) : '';												
								$s = isset($ck['s']) ? ($ck['s']) : '';												
								$i = isset($ck['i']) ? ($ck['i']) : '';												
								$a = isset($ck['a']) ? ($ck['a']) : '';	
								$m = (int)$m;
								if($m==0){
									$persen = 0;
								}else{
									$persen = $m/(int)$y* 100;
									$persen = round($persen);
								}
								?>								
								<td><?php echo "$y"; ?></td>
								<td><?php echo "$x"; ?></td>
								<td><?php echo "$m"; ?></td>
								<td><?php echo "$s"; ?></td>
								<td><?php echo "$i"; ?></td>
								<td><?php echo "$a"; ?></td>
								<td><?php echo "$persen%"; ?></td>
							</tr>
							<?php
							$noz++;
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
var kls = $("#kls").val();
var bln = $("#bln").val();
var rowid = $(this).data('id');
var image = new Image();
	image.src = rowid;
	$.ajax({
		url : "ra_kelasmuridcetak.php?kls="+kls+"&bln="+bln,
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
</script>
</body>
</html>

<?php
}else{
	header("location:../index.php");
}
?>