<?php 
session_start();
include_once('proses/kelas.php');
$user = new database();
if(isset($_SESSION['admin']))
{
$lama = $user->lembaga($_SESSION['sekolah']);
$jurusan = $user->jurusan($_SESSION['sekolah']);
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
              <li class="breadcrumb-item active">Data Kelas</li>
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
                <div class="mb-3 row">						  
    				<label class="col-form-label">Kelas Lama</label>
    				<div class="col-sm-4">
    					<select class="form-control" name="lama" id="lama" required>
    						<option value="">Pilih Kelas</option>
    					<?php
    					$tampil = $user->tampil($_SESSION['sekolah']);
    						foreach($tampil as $row){
    					?>
    						<option value="<?php echo "$row[id_kelas]"; ?>"><?php echo "$row[nama_kelas]"; ?></option>
    					<?php
    						}
    					?>
    					</select>
    					<span id="notiflama" style="color:red;display:none;">Kelas Lama Belum Di pilih</span>
				    </div>
    				<label class="col-form-label">Kelas Baru</label>
    				<div class="col-sm-4">
    					<select class="form-control" name="baru" id="baru" required>
    						<option value="">Pilih Kelas</option>
    					<?php
    					$baru = $user->baru();
    						foreach($baru as $row){
    					?>
    						<option value="<?php echo "$row[id_kelas]"; ?>"><?php echo "$row[nama_kelas]"; ?></option>
    					<?php
    						}
    					?>
    					    <option value="lulus">Lulus</option>
    					</select>
    					<span id="notifbaru" style="color:red;display:none;">Kelas Baru Belum Di pilih</span>
				    </div>
				    <div class="col-sm-2">
    					<input type="submit" class="btn btn-primary" id="proses" value="Proses">
				    </div>
				    <span id="animasi" style="display:none;"><img src="animasi.gif" width="50px"/></span>
			    </div>
              </div><!-- /.card-header -->
              <div class="card-body">
			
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
$('#lama').change(function() {
    var id = $("#lama").val();
	$.ajax({
		url : "kelasnaikget.php",
		method : "POST",
		data : {"id":id},
		success: function(data){
			$(".card-body").html(data);
		}
	})
})
$("#proses").click(function(){	
	var lama = $("#lama").val();
	var baru = $("#baru").val();
	var murid = [];
	var mrd = $('.datamurid:checked');
	$(".datamurid:checked").each(function(){
		murid.push(this.value);
	});
if(lama.length==""){
    $("#notiflama").show();
    $("#notiflama").fadeOut(3000);
}else if(mrd.length==0){
    $("#notifmurid").show();
    $("#notifmurid").fadeOut(3000);
}
else if(baru.length==""){
    $("#notifbaru").show();
    $("#notifbaru").fadeOut(3000);
}else{
	$("#simpan").prop("disabled",true);
	$("#animasi").show();
	$.ajax({
		url : "kelascrud.php",
		method : "POST",
		data : {						
			"lama":lama,
			"baru":baru,
			"murid":murid,
			"status":"naik"
		},
		success: function(data){
			window.location = "kelasnaik.php"		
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