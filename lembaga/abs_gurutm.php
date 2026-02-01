<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/abs_gurutm.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$hr = date("w");
$hr = $hr+1;
$kelas = $koneksi->kelas($_SESSION['idlem'], $hr);
$mapel = $koneksi->mapel($_SESSION['idlem'], $hr);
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
@media only screen and (min-width: 300px) {
#animasi{
	z-index:10;
	top:80px;
	left:100px;
	}
#animasix{
	z-index:100;
	top:250px;
	left:100px;
	}	
}
@media only screen and (min-width: 600px) {
#animasix{
	z-index:100;
	top:250px;
	left:500px;
	}
#animasi{
	z-index:10;
	top:90px;
	left:500px;
	}
}
/*refresh*/
.refresh{
	padding-left:10px;
}
/**select mapel kelas*/
select{
	border-radius : 5px;
	background-color: white;
	box-shadow: 1px 1px 2px #00FFFF;
}
#mapel{
	width:35%;
	height:30%;
}
#kelas{
	width:33%;
	height:30%;
}
#alasan{
	width:50%;
	height:30%;
}
#ket{
	width:20%;
	height:30%;
}
/*absensi tabel*/
input[type=radio] {
    border: 0px;
    width: 25px;
    height: 2em;
}
input[type="radio"] {
	-ms-transform: scale(1.5); /* IE 9 */
	/*-webkit-transform: scale(1.5);*/ /* Chrome, Safari, Opera */
	/*transform: scale(1.5);*/
}
.headertbl {
	position: sticky;
	top:0;
	background-color:#E0FFFF;
	word-wrap: break-word;
}
.bungkustbl {
	z-index:10;
	padding-left:0px;
	width: 100%;
	height: 300px;
	overflow: auto;
}
thead{
	position: sticky;
	top: 0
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
				<div id="pilih">
				<select id="kelas">
					<option value="">Pilih Kelas</option>
					<?php																		
					foreach($kelas as $row){
					?>
						<option value="<?php echo "$row[id_kelas]"; ?>"><?php echo "$row[nama_kelas]"; ?></option>
					<?php
					}
					?>
				</select>
				<select id="mapel">
					<option value="">Pilih Mapel</option>
					<?php																		
					foreach($mapel as $row){
					?>
						<option value="<?php echo "$row[id_mapel]"; ?>"><?php echo "$row[nama_mapel]"; ?></option>
					<?php
					}
					?>
				</select>
				<button type="button" id="pilihan" class="btn btn-sm btn-primary">Pilih</button>
				</div>
				<div id="keterangan">
				</div>
				<span id="animasi" style="display:none; position:fixed;"><img src="animasi.gif" width="50px"/></span>
				<span id="notif" style="display:none;">Kelas Dan Mapel Tidak Boleh Kosong</span>
              </div><!-- /.card-header -->
			<div class="card-body">		
			  <div class="row">			  
			  <span id="animasix" style="display:none; position:fixed;"><img src="animasi.gif" width="50px"/></span>
			  <p style="color:green; display:none" id="pesan">Data Sudah Diubah</p>
			  <p style="color:blue"><?php $tgl = date("d-m-Y"); echo "$_SESSION[sms] - $_SESSION[tapel] Tanggal: $tgl";?></p>
				<div class="bungkustbl">
					<table class="table table-borderless">
					<thead>
						<tr>
							<th class="headertbl" scope="col">Nama</th>
							<th class="headertbl" scope="col">M</th>
							<th class="headertbl" scope="col">S</th>
							<th class="headertbl" scope="col">I</th>
							<th class="headertbl" scope="col">D</th>
							<th class="headertbl" scope="col">A</th>
						</tr>
					</thead>
					</table>
				</div>
							
              </div>
			  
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
  
	<div class="modal fade" id="editku">
		<div class="modal-dialog" role="document">
			<div class="modal-content" style="border-top-color:#00c0ef; border-top-style:solid; border-width:5px;">
				<div class="modal-header">
					 <h4 class="modal-title">Form Edit Absen</h4>
					  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					  </button>
				</div>
				<div class="modal-body">
					<div class="editabsen"></div>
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
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script type="text/javascript">
$(document).ready(function() {
	$("#pilihan").click(function(){
	$("tbody").remove();
	var kls = $("#kelas").val();
	var mpl = $("#mapel").val();
	if(kls.length=="" || mpl.length==""){
		$("#notif").show();
		$("#notif").fadeOut(2000);
		$("tbody").remove();
	}else{
	$("#animasi").show();		
		$.ajax({
			url : "abs_gurutmket.php",
			method : "POST",
			data : 'kls='+kls+'&mpl='+mpl,
			success: function(data){
				$("#animasi").hide();
				$('#keterangan').html(data);
			}
		})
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