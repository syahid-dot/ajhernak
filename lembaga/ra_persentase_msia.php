<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/ra_persentase_msia.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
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
				<h5><a href="ra_kelas.php"><i class="fas fa-arrow-left"></i>Kembali</a></h5>
              </div><!-- /.card-header -->
              <div class="card-body">
				<a href="#" data-id="../admin/tmp/smk.jpg" class="btn btn-warning cetak">Cetak</a>
				<a href="ra_persentase_msiaexport.php?exp=kelas" class="btn btn-success">Export</a>
				<br>
				<h5 class="card-title">Rekap Persentase Absensi Perkelas</h5>				
				<table id="fixed-headers">
					<thead>
						<tr>
							<th style="width:5%;">#</th>							
							<th style="width:20%;">Kelas</th>
							<th style="width:15%;">Jumlah Murid</th>
							<th style="width:10%;">Total Jam</th>
							<th style="width:10%;">Total Hari</th>
							<th style="width:5%;">M</th>
							<th style="width:5%;">S</th>
							<th style="width:5%;">I</th>
							<th style="width:5%;">A</th>
							<th style="width:10%;">Persentase Murid</th>
							<th style="width:10%;">Persentase Mapel</th>
						</tr>
					</thead>
					<tbody>
							<?php
							$no=1;
							$total=0;
						if (is_array($kelas) || is_object($kelas))
						{
							foreach($kelas as $row){
							$jam = $koneksi->kelasjam($row['id_kelas']);
							$hari = $koneksi->kelashari($row['id_kelas']);
							$mrd = $koneksi->kelasmurid($row['id_kelas']);
							if (is_array($jam) || is_object($jam))
							{						
								foreach($jam as $jm){
								$mpl = $koneksi->kelasmpl($jm['tgl_absen_mapel'], $row['id_kelas']);
									if (is_array($mpl) || is_object($mpl))
									{
										foreach($mpl as $mpl){
										$jum = $koneksi->kelasjum($jm['tgl_absen_mapel'], $mpl['id_mapel'], $row['id_kelas']);
										$total = $total + $jum['jml'];
										}
									}
								}
							}					
							$ck = $koneksi->kelasck($row['id_kelas']);
							$m = isset($ck['m']) ? ($ck['m']) : '';
							$s = isset($ck['s']) ? ($ck['s']) : '';
							$i = isset($ck['i']) ? ($ck['i']) : '';
							$a = isset($ck['a']) ? ($ck['a']) : '';
							$jml = isset($mrd['mrd']) ? ($mrd['mrd']) : '';;
							$jml = $total * $jml;
							if((int)$m==0){
								$m = 0;
							}else{								
								$m = $m*100/ $jml;
								$m = round($m);
							}
							if((int)$s==0){
								$s = 0;
							}else{
								$s = $s*100/ $jml;
								$s = round($s);
							}
							if((int)$i==0){
								$i = 0;
							}else{
								$i = $i*100/ $jml;
								$i = round($i);
							}
							if((int)$a==0){
								$a = 0;
							}else{
								$a = $a*100/ $jml;
								$a = round($a);
							}
							?>
							<tr>
							  <td><?php echo "$no"; ?></td>							  							  				 
							  <td><?php echo "$row[nama_kelas]"; ?></td>						  
							  <td><?php echo "$mrd[mrd]"; ?></td>
							  <td><?php echo "$total Jam"; ?></td>
							  <td><?php echo "$hari[jml]"; ?></td>
							  <td><?php echo "$m%"; ?></td>							  						  
							  <td><?php echo "$s%"; ?></td>							  						  
							  <td><?php echo "$i%"; ?></td>							  						  
							  <td><?php echo "$a%"; ?></td>							  						  
							  <td><a href="ra_persentase_msiamurid.php?<?php echo "kls=$row[id_kelas]";?>"><i class="fas fa-info-circle"></i>Klik</a></td>					  						  
							  <td><a href="ra_persentase_msiamapel.php?<?php echo "kls=$row[id_kelas]";?>"><i class="fas fa-info-circle"></i>Klik</a></td>					  						  
							</tr>
							<?php
								$no++;
								$total=0;
								}
						}
							?>
					</tbody>
					</table>
					Rumus : <br>
					Total Murid x Total Jam = n<br>
					n : Total M X 100 = Hasil%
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
$(".cetak").click(function() {
var rowid = $(this).data('id');
var image = new Image();
	image.src = rowid;
	$.ajax({
		url : "ra_persentase_msiacetak.php",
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