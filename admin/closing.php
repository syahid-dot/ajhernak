<?php 
session_start();
include_once('proses/closing.php');
$user = new database();
if(isset($_SESSION['admin']))
{
$jadwal = $user->jadwal($_SESSION['sekolah']);
$absen = $user->absen($_SESSION['sekolah']);
$dp = $user->datangpulang($_SESSION['sekolah']);
$kg = $user->kegiatan($_SESSION['sekolah']);
$jabatan = $user->jabatan($_SESSION['sekolah']);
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
              <li class="breadcrumb-item active">Data Closingan</li>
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
					<table class="table table-bordered table-striped">
					<thead>
						<tr>
						  <th>#</th>
						  <th>Data Pembelajaran</th>
						  <th>Ket</th>				  
						</tr>
					</thead>
					<tbody>
						<tr>
						  <td>1</td>
						  <td>Jabatan</td>
						  <td><?php if(is_null($jabatan)){ echo "Sudah Closing"; }else{ ?> <a href="#" class="absensi"><i class="fas fa-times-circle"></i></a> <?php } ?></td>						  
						</tr>
						<tr>
						  <td>2</td>
						  <td>Jadwal</td>
						  <td><?php if(is_null($jadwal)){ echo "Sudah Closing"; }else{ ?> <a href="#" class="jadwal"><i class="fas fa-times-circle"></i></a> <?php } ?></td>						  
						</tr>
						<tr>
						  <td>3</td>
						  <td>Absensi(Abs Mapel, Abs Kegiatan, Abs Datang Pulang)</td>
						  <td>
							<?php if((is_null($absen))and(is_null($dp))and(is_null($kg))){ echo "Sudah Closing"; }else{ ?> <a href="#" class="absensi"><i class="fas fa-times-circle"></i></a> <?php } ?>
						 </td>						  
						</tr>					
					</tbody>
					</table>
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
  
  <div class="modal fade" id="jadwal">
	<div class="modal-dialog">
	  <div class="modal-content">
		<div class="modal-header">
		  <h4 class="modal-title">Closing Jadwal</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body jadwalx">
			
		</div>
		<div class="modal-footer">
		  <span id="animasix" style="display:none;"><img src="animasi.gif" width="50px"/></span>
		  <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
		  <button type="submit" class="btn btn-primary" id="jadwalx">Proses</button>
		</div>
	  </div>
	  <!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
  </div>
  <!-- /.modal -->  
  
  <div class="modal fade" id="absensi">
	<div class="modal-dialog">
	  <div class="modal-content">
		<div class="modal-header">
		  <h4 class="modal-title">Closing Absensi</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body absensix">
			
		</div>
		<div class="modal-footer">
		  <span id="animasi" style="display:none;"><img src="animasi.gif" width="50px"/></span>
		  <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
		  <button type="submit" class="btn btn-primary" id="absensix">Proses</button>
		</div>
	  </div>
	  <!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
  </div>
  <!-- /.modal -->
 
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
<!-- inputmask -->
<script src="../plugins/js/inputmask.js"></script>
<script type="text/javascript">
$(".jadwal").click(function() {
	$("#jadwal").modal("show");
	$.ajax({
		url : "closingget.php",
		method : "POST",
		data : {"status":"jadwal",},
		success: function(data){
			$(".jadwalx").html(data);		
		}
	})	
})
$(".absensi").click(function() {
	$("#absensi").modal("show");
	$.ajax({
		url : "closingget.php",
		method : "POST",
		data : {"status":"absensi",},
		success: function(data){
			$(".absensix").html(data);		
		}
	})	
})
$("#jadwalx").click(function() {
	$("#animasix").show();
	$("#jadwalx").prop("disabled",true);
	$.ajax({
		url : "closingcrud.php",
		method : "POST",
		data : {"status":"jadwal",},
		success: function(data){
			window.location = "closing.php"		
		}
	})	
})
$("#absensix").click(function() {
	$("#animasi").show();
	$("#absensix").prop("disabled",true);
	$.ajax({
		url : "closingcrud.php",
		method : "POST",
		data : {"status":"absensi",},
		success: function(data){
			window.location = "closing.php"		
		}
	})	
})
</script>
</body>
</html>

<?php
}else{
	header("location:index.php");
}
?>