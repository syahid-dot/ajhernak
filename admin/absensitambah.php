<?php 
session_start();
include_once('proses/absensi.php');
$user = new database();
if(isset($_SESSION['admin']))
{
$tgl = date("Y-m-d");
$hari = $user->hari();
$kelas = $user->kelas($_SESSION['sekolah']);
$mapel = $user->mapel($_SESSION['sekolah']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Informasi Pendidikan</title>
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../dist/css/adminlte.min.css">  
  <!-- Select 2 -->
  <link rel="stylesheet" href="../dist/css/select2.min.css">
<style type="text/css">
@media only screen and (min-width: 300px) {
#animasi{
	z-index:10;
	top:100px;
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
	width:50%;
	height:30%;
}
#kelas{
	width:30%;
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
        <span class="nav-link">ADMINISTRATOR</span>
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
              <li class="breadcrumb-item"><a href="#">Administrator</a></li>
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
        <div class="row">
          <!-- Left col -->
          <section class="col-lg-12 connectedSortable">
            <!-- Custom tabs (Charts with tabs)-->
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">               
					
                </h3> 
              </div><!-- /.card-header -->
              <div class="card-body">					
					<div class="mb-3 row" id="hmk">
						<div class="col-sm-2">
							<input type="date" class="form-control" id="tanggal" autocomplete="off">
							<span id="notiftg" style="color:red;display:none;">Tanggal Tidak Boleh Kosong</span>
						</div>
						<div class="col-sm-2">
							<select class="form-control" id="hari">
								<option value="">Pilih Hari</option>
							<?php
							foreach($hari as $hr){
							?>
								<option value="<?php echo "$hr[id_hari]"; ?>"><?php echo "$hr[nama_hari]"; ?></option>
							<?php
							}
							?>
							</select>
							<span id="notifhr" style="color:red;display:none;">Hari Belum DI Pilih</span>
						</div>
						<div class="col-sm-3">
							<select class="form-control" id="mapel">
								<option value="">Pilih Mapel</option>
							<?php
							foreach($mapel as $mpl){
							?>
								<option value="<?php echo "$mpl[id_mapel]"; ?>"><?php echo "$mpl[nama_mapel]"; ?></option>
							<?php
							}
							?>
							</select>
							<span id="notifmp" style="color:red;display:none;">Mapel Belum DI Pilih</span>
						</div>						
						<div class="col-sm-3">
							<select class="form-control" id="kelas">
								<option value="">Pilih Kelas</option>
							<?php
							foreach($kelas as $kls){
							?>
								<option value="<?php echo "$kls[id_kelas]"; ?>"><?php echo "$kls[nama_kelas]"; ?></option>
							<?php
							}
							?>							
							</select>
							<span id="notifkl" style="color:red;display:none;">Kelas Belum DI Pilih</span>
						</div>						
						<div class="col-sm-2">
							<input type="submit" class="btn btn-success" id="pilih" value="Pilih">
						</div>
					</div>
					<div id="datajam"></div>
					<span id="animasi" style="display:none;"><img src="animasi.gif" width="50px"/></span>
					<span id="animasix" style="display:none; position:fixed;"><img src="animasi.gif" width="50px"/></span>
					<div id="datamurid"></div>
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
<!-- Select 2 -->
<script src="../plugins/js/select2.min.js"></script>
<script type="text/javascript">
$("#hari").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Hari"
});
$("#kelas").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Kelas"
});
$("#mapel").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Mapel"
});
$("#pilih").click(function(){
	var tanggal = $("#tanggal").val();
	var hari = $("#hari").val();
	var mapel = $("#mapel").val();
	var kelas = $("#kelas").val();	
if(tanggal.length==""){
    $("#notiftg").show();
    $("#notiftg").fadeOut(3000);
}else if(hari.length==""){
    $("#notifhr").show();
    $("#notifhr").fadeOut(3000);
}else if(mapel.length==""){
    $("#notifmp").show();
    $("#notifmp").fadeOut(3000);
}else if(kelas.length==""){
    $("#notifkl").show();
    $("#notifkl").fadeOut(3000);
}else{
	$("#animasi").show();
	$.ajax({
		url : "absensitambahjam.php",
		method : "POST",
		data : {
			"tanggal":tanggal,
			"hari":hari,
			"mapel":mapel,
			"kelas":kelas,
		},
		success: function(data){
			$("#animasi").hide();			
			$("#datamurid").html();
			$("#datajam").html(data);
		}
	});
}
})
</script>
</body>
</html>

<?php
}else{
	header("location:index.php");
}
?>