<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/ra_rekap.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$kelas = $koneksi->kelas($_SESSION['idguru']);
$bulan = $koneksi->bulan();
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
				<select id="kelas" name="kelas">
					<?php																		
					foreach($kelas as $row){
					?>
						<option value="<?php echo "$row[id_kelas]_$row[nama_kelas]"; ?>"><?php echo "$row[nama_kelas]"; ?></option>
					<?php
					}
					?>
				</select>
				<select id="bulan" name="bulan">
					<?php																		
					foreach($bulan as $rows){
					?>
						<option value="<?php echo "$rows[id_bulan]_$rows[english]_$rows[nama_pan]"; ?>"><?php echo "$rows[nama_pan]"; ?></option>
					<?php
					}
					?>						
				</select>
				<button type="submit" class="btn btn-success btn-sm" name="pilih">Pilih</button>
				</form>
				</span></br>
              </div><!-- /.card-header -->
			<div class="card-body">						  
				<?php
				if(isset($_POST['pilih'])){
				$kls = explode("_", $_POST['kelas']);
				$tmp = explode("_", $_POST['bulan']);
				$jumlah = $koneksi->jumlahhari($tmp[1]);				
				$tam = explode("-", $jumlah['tgl_absen_mapel']);
				$jumHari = cal_days_in_month(CAL_GREGORIAN, $tmp[0], $tam[0]);
				$murid = $koneksi->murid($kls[0]);
				$jmlmurid = $koneksi->jummurid($kls[0]);
				?>
				<a href="#" data-id="../admin/tmp/smk.jpg" class="btn btn-warning cetak">Cetak</a>
				<a href="ra_rekapexport.php?id=<?php echo "$_POST[kelas]_$_POST[bulan]"; ?>" class="btn btn-success">Export</a>
				<input type="hidden" id="kls" value="<?php echo "$_POST[kelas]_$_POST[bulan]"; ?>">
					<table id="fixed-headers">
					<thead>
						<tr>
							<th style="width:5%;" rowspan="2">#</th>
							<th style="width:20%;" rowspan="2">Nama</th>
							<th style="width:10%;" rowspan="2">Kelas</th>
							<th style="width:5%;">Bulan</th>
							<th style="width:60%;" colspan="<?php echo "$jumHari"; ?>" target="_blank"><?php echo "$tmp[2]"; ?></th>							
						</tr>
						<tr>
							<th>Tanggal</th>						
						<?php
						for($i=1; $i<=$jumHari; $i++){
							if($i<=10){
							$tgl = $tam[0]."-0".$tmp[0]."-0".$i;
							}else{
								$tgl = $tam[0]."-".$tmp[0]."-".$i;
							}
						?>
							<th><?php echo "$i"; ?></th>
						<?php
						}
						?>
						</tr>
					</thead>
					<tbody>
					<?php
					$no=1;					
					foreach($murid as $row){					
					?>
						<tr>
							<td><?php echo "$no"; ?></td>							  
							<td><?php echo "$row[nama_murid]"; ?></td>							  
							<td><?php echo "$row[nama_kelas]"; ?></td>						  
							<td></td>
						<?php
						for($i=1; $i<=$jumHari; $i++){						
						if($i<=10){
							$tgl = $tam[0]."-0".$tmp[0]."-0".$i;
						}else{
							$tgl = $tam[0]."-".$tmp[0]."-".$i;
						}
						$ck = $koneksi->ck($row['id_murid'], $tgl);
						if(!is_null($ck)){
							echo "<td rowspan='1'>";
								foreach($ck as $ckk){
									echo"$ckk[ck],";
								}
							echo "</td>";
						}else{
								if($no==1){
									echo "<td style='background-color:red;' rowspan='$jmlmurid[jml]'>L i b u r</td>";
								}
							}
						}
						?>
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
$(".cetak").click(function() {
var kls = $("#kls").val();
var rowid = $(this).data('id');
var image = new Image();
	image.src = rowid;
	$.ajax({
		url : "ra_rekapcetak.php?id="+kls,
		method : "POST",
		data : {"rowid":rowid},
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