<?php 
session_start();
include_once('proses/akses.php');
$user = new database();
if(isset($_SESSION['admin']))
{
$menu = $user->menuakses();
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
                  <a href="aksestambah.php" class="btn btn-primary btn-sm"><i class="fas fa-plus-circle"></i>Atur</a>
                </h3> 
              </div><!-- /.card-header -->
              <div class="card-body">
				<span id="pesan" style="color:green;"><?php if(@$_SESSION['notif']!=""){ echo "$_SESSION[notif]"; $_SESSION['notif']=""; } ?></span>
					<table class="table table-bordered table-striped">
					<thead>
						<tr>
							<th>#</th>
							<th>Nama Guru</th>
							<th>Jenis Kelamin</th>
							<th>Jabatan</th>
							<th>Menu</th>							
						</tr>
					</thead>
					<tbody>
					<?php
					$no=1;
					if (is_array($menu) || is_object($menu))
					{
					foreach($menu as $row){
					$guru = $user->tampil($row['id_guru']);
					?>
						<tr>
							<td><?php echo "$no"; ?></td>
							<td><?php echo "$guru[nama_guru]"; ?></td>
							<td><?php if($guru['kelamin']==1){ echo "Laki-laki"; }else{ echo "Perempuan"; } ?></td>
							<td><?php echo "$guru[nama_jbt]"; ?></td>
							<td><a href="#" class="lihat" data-toggle="modal" data-id="<?php echo "$row[id_guru]";?>"><i class="fa fa-check"></i></a></td>
						</tr>
					<?php
					$no++;
						}
					}
					?>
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

  <div class="modal fade" id="lihat">
	<div class="modal-dialog">
	  <div class="modal-content">
		<div class="modal-header">
		  <h4 class="modal-title">Lihat Menu Hak Akses</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">
			
		</div>
		<div class="modal-footer">
		  <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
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
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script>
$(document).ready(function(){ 
	$("#pesan").fadeOut(5000);
    $(".lihat").click(function() {
    $("#lihat").modal("show");
    var id = $(this).data('id');
    	$.ajax({
		url : "akseslihatget.php",
		method : "POST",
		data : {
			"nama":id
		},
		success: function(data){
			$(".modal-body").html(data);
		}
	});	
    })
});
</script>
</body>
</html>

<?php
}else{
	header("location:index.php");
}
?>