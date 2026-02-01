<?php 
session_start();
include_once('proses/akses.php');
$user = new database();
if(isset($_SESSION['admin']))
{
$guru = $user->guru($_SESSION['sekolah']);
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
              <li class="breadcrumb-item active">Hak Akses</li>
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
				<div class="mb-3 row">
					<label class="col-sm-2 col-form-label">Guru</label>
					<div class="col-sm-10">
					  <select class="form-control" id="nama" name="nama" required>
						<option value="">Pilih Nama Guru</option>
					<?php
						foreach($guru as $row){
							echo "<option value='$row[id_guru]'>$row[nama_guru]</option>";
						}
					?>
					  </select>
					</div>
				</div>
				<span id="notifnm" style="color:red;display:none;">Nama Guru Belum Dipilih</span>
				<div id="tampil">
					
				</div>
				<div id="tampilsub">
					
				</div>				
				<div class="modal-footer">
					<span id="animasi" style="display:none;"><img src="animasi.gif" width="50px"/></span>
					<a href="akses.php" class="btn btn-danger">Kembali</a>
					<button type="submit" id="simpan" class="btn btn-primary">Simpan</button>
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
  <div class="modal fade" id="submenu" role="dialog">
	<div class="modal-dialog">
	  <div class="modal-content">
		<div class="modal-header">
		  <h4 class="modal-title">Daftra Sub Menu</h4>
		  
		</div>
		<div class="modal-body">
			<div class="submenu"></div>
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
<!-- Select 2 -->
<script src="../plugins/js/select2.min.js"></script>
<script language="javascript" type="text/javascript">
$("#nama").select2({
	theme: "classic",
	placeholder: "Pilih Nama Guru",
});
$("#nama").change(function(){
	var id = $("#nama").val();
	$.ajax({
		url : "aksestambahget.php",
		method : "POST",
		data : {"id":id},
		success: function(data){
			$('#tampil').html(data);
		},
	})
});

$(document).ready(function () {
	$("#simpan").click(function(){
		var nama = $("#nama").val();
		var kelas = new Array();
		var guru = new Array();
		var menu = new Array();
		var gru = $('.guru:checked');
		var mnu = $('.menu:checked');
		$('.kelas:checked').each(function(){		
			kelas.push($(this).val());    
		});
		$('.guru:checked').each(function(){		
			guru.push($(this).val());    
		});
		$('.menu:checked').each(function(){		
			menu.push($(this).val());    
		});
		if(nama.length == ""){
			$("#notifnm").show();
			$("#notifnm").fadeOut(3000);
		}else if(gru.length == 0){
			$("#notifgr").show();
			$("#notifgr").fadeOut(3000);
		}else if(mnu.length == 0){
			$("#notifmn").show();
			$("#notifmn").fadeOut(3000);
		}else{
			$("#simpan").prop("disabled",true);
			$("#animasi").show();
			$.ajax({
				url : "aksescrud.php",
				method : "POST",
				data : {"nama":nama, "kelas":kelas, "guru":guru, "menu":menu, "status":"simpan"},
				success: function(data){
					window.location.href = "akses.php";
				}
			});
		}
	});
});

</script>
</body>
</html>

<?php
}else{
	header("location:index.php");
}
?>