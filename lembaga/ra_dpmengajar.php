<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/ra_dpguru.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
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
				<h5>Absen Mapel Hari Ini(<?php $tanggal = date("Y-m-d"); echo "$tanggal"; ?>)</h5>
              </div><!-- /.card-header -->
			<div class="card-body">						  				
				<?php						
				$hr = date("w");
				$hr = $hr+1;
				$kelas = $koneksi->kelas($_SESSION['idguru']);
				$jumlah = $koneksi->kelasjumlah($_SESSION['idguru']);
				$jam = $koneksi->jam($_SESSION['idlem'], $hr);
				?>				
					<table id="fixed-headers">
					<thead>
						<tr>
							<th style="width:5%;" rowspan="2">Jam</th>						
							<th style="width:5%;" colspan="<?php echo "$jumlah[jml]"; ?>">Kelas</th>						
						</tr>						
						<tr>
						<?php
						if (is_array($kelas) || is_object($kelas))
						{
							foreach($kelas as $kls){
						?>
								<th><?php echo "$kls[nama_kelas]"; ?></th>	
						<?php
							}
						}
						?>
						</tr>
					</thead>
					<tbody>				
						<?php
						if(is_array($jam) || is_object($jam)){
						foreach($jam as $jm){																
						?>
						<tr>							
							<td><?php $substring_akhir = substr($jm['nama_jam'], -1); echo "$substring_akhir"; ?></td>
						<?php
						if (is_array($kelas) || is_object($kelas))
						{
						foreach($kelas as $kls){
							$jdw = $koneksi->jadwal($kls['id_kelas'], $jm['id_jam']);							
							$mapel = isset($jdw['id_mapel']) ? $jdw['id_mapel'] : '';
						$murid = $koneksi->jummurid($kls['id_kelas']);
						$absen = $koneksi->jumabsen($kls['id_kelas'], $mapel, $tanggal);
						?>
							<td><?php if($murid['jml']==$absen['jum']){echo "<a href='#lihat' data-toggle='modal' data-id='$kls[id_kelas]#$jm[id_jam]#$kls[nama_kelas]#$jm[nama_jam]' style='color:green'><i class='fas fa-check'></i></a>"; }else{ echo "<a href='#lihat' data-toggle='modal' data-id='$kls[id_kelas]#$jm[id_jam]#$kls[nama_kelas]#$jm[nama_jam]' style='color:red;'><i class='fas fa-times'></i></a>"; }?></td>
						<?php
							}
						}
						?>
						</tr>
						<?php
								
							}
						}
						?>
					</tbody>
					</table>
					<i class="fas fa-check" style="color:green;"> Sudah Absen</i>
					<i class="fas fa-times" style="color:red;"> Belum Absen</i>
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

	<div class="modal fade" id="lihat" role="dialog">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content" style="border-top-color:#00c0ef; border-top-style:solid; border-width:5px;">
				<div class="modal-header">
					<h4 class="modal-title">Data Jadwal</h4>
					  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					  </button>
				</div>
				<div class="modal-body">
					<div class="lihat"></div>
				</div>
			</div>
		</div>
	</div>
	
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
	$('#lihat').on('show.bs.modal', function (e) {
		var rowid = $(e.relatedTarget).data('id');
		//menggunakan fungsi ajax untuk pengambilan data
		$.ajax({
			type : 'post',
			url : 'ra_dpmengajarlihat.php',
			data :  'rowid='+ rowid,
			success : function(data){
			$('.lihat').html(data);//menampilkan data ke dalam modal
			}
		});
	 });
});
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