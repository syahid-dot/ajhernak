<?php 
session_start();
include_once('proses/mapel.php');
$user = new database();
if(isset($_SESSION['admin']))
{
$tampil = $user->tampil($_SESSION['sekolah']);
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
              <li class="breadcrumb-item active">Mata Pelajaran</li>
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
                  <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#tambah"><i class="fas fa-plus-circle"></i>Tambah</button>
                </h3> 
              </div><!-- /.card-header -->
              <div class="card-body">
				<span id="pesan" style="color:green;"><?php if(@$_SESSION['notif']!=""){ echo "$_SESSION[notif]"; $_SESSION['notif']=""; } ?></span>
					<table class="table table-bordered table-striped">
					<thead>
						<tr>
							<th>#</th>
							<th>Nama Mapel</th>
							<th>Aksi</th>							
						</tr>
					</thead>
					<tbody>
					<?php
					$no=1;
					if (is_array($tampil) || is_object($tampil))
					{
					foreach($tampil as $row){
					?>
						<tr>
							<td><?php echo "$no"; ?></td>
							<td><?php echo "$row[nama_mapel]"; ?></td>						
							<td>
								<a href="#" class="edit" data-id="<?php echo "$row[id_mapel]#$row[nama_mapel]"; ?>"><i class="fas fa-pen"></i></a>/.\
								<a href="#" class="hapus" data-id="<?php echo "$row[id_mapel]#$row[nama_mapel]"; ?>"><i class="fas fa-trash"></i></a>
							</td>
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
  
  <div class="modal fade" id="tambah">
	<div class="modal-dialog">
	  <div class="modal-content">
		<div class="modal-header">
		  <h4 class="modal-title">Input Mapel</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">			
			<div class="mb-3 row groupku after-add-more">
				<label class="col-sm-2 col-form-label">Nama Mapel</label>
				<div class="col-sm-8">
				  <input type="text" class="form-control nama" id="nama" placeholder="Nama Mapel">
				</div>
				<label class="col-sm-2 col-form-label"><a href="#" class="add-more"><i class="fa fa-plus"></i></a></label>
			</div>
			<span id="notifnama" style="color:red;display:none;">Nama Mapel Belum Diisi</span>
		<!-- class hide membuat form disembunyikan  -->
        <!-- hide adalah fungsi bootstrap 3, klo bootstrap 4 pake invisible  -->
        <div class="copy invisible">
			<div class="mb-3 row groupku">
				<label class="col-sm-2 col-form-label">Nama Mapel</label>
				<div class="col-sm-8">
				  <input type="text" class="form-control nama" placeholder="Nama Mapel">
				</div>
				<label class="col-sm-2 col-form-label">
					<a href="#" class="remove"><i class="fa fa-times text-danger"></i></a>
				</label>
			</div>
		</div>					
			<div class="modal-footer">
			  <span id="animasix" style="display:none;"><img src="animasi.gif" width="50px"/></span>
			  <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
			  <button type="submit" class="btn btn-primary" id="simpan">Simpan</button>
			</div>
		</div>		
	  </div>
	  <!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
  </div>
  <!-- /.modal -->  
  
  <div class="modal fade" id="edit">
	<div class="modal-dialog">
	  <div class="modal-content">
		<div class="modal-header">
		  <h4 class="modal-title">Edit Data Mapel</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">
			<input type="hidden" id="aidi">
			<input type="text" id="nyamah" class="form-control" placeholder="Nama Mapel">
		</div>
		<span id="notifedit" style="color:red;display:none;">Nama Mapel Belum Diisi</span>
		<div class="modal-footer">
		  <span id="animasiy" style="display:none;"><img src="animasi.gif" width="50px"/></span>
		  <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
		  <button type="submit" class="btn btn-primary" id="editx">Ubah</button>
		</div>		
	  </div>
	  <!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
  </div>
  <!-- /.modal -->   

  <div class="modal fade" id="hapus">
	<div class="modal-dialog">
	  <div class="modal-content">
		<div class="modal-header">
		  <h4 class="modal-title">Data Hapus</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">
			<div class="datahapus"></div>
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
<script type="text/javascript">
$("#pesan").fadeOut(5000);
$(document).ready(function() {
  $(".add-more").click(function(){ 
	  var html = $(".copy").html();
	  $(".after-add-more").after(html);
  });

  // saat tombol remove dklik control group akan dihapus 
  $("body").on("click",".remove",function(){ 
	  $(this).parents(".groupku").remove();
  });
});
$("#simpan").click(function(){
	var nm = $("#nama").val();
	var nama = new Array();
	$('.nama').each(function(){
		$cek = $(this).val();
		if($cek!=""){
			nama.push($(this).val());
		}
	});
if(nm.length==""){
    $("#notifnama").show();
    $("#notifnama").fadeOut(3000);
}else{
	$("#simpan").prop("disabled",true);
	$("#animasix").show();
	$.ajax({
		url : "mapelcrud.php",
		method : "POST",
		data : {"nama":nama, "status":"simpan"},
		success: function(data){
			window.location = "mapel.php"			
		}
	});
}
})
$(".edit").click(function() {
var rowid = $(this).data('id');
var tmp = rowid.split("#");
	$("#edit").modal("show");
	$('#aidi').val(tmp[0]);		
	$('#nyamah').val(tmp[1]);		
})
$("#editx").click(function() {
var id = $("#aidi").val();
var nama = $("#nyamah").val();
if(nama.length==""){
    $("#notifedit").show();
    $("#notifedit").fadeOut(3000);
}else{
	$("#editx").prop("disabled",true);
	$("#animasiy").show();
		$.ajax({
			url : "mapelcrud.php",
			method : "POST",
			data : {"id":id, "nama":nama, "status":"edit"},
			success: function(data){
				window.location = "mapel.php"	
			}
		});
	}
})
$(".hapus").click(function() {
$("#hapus").modal("show");
var id = $(this).data('id');
	$.ajax({
		url : "mapelhapus.php",
		method : "POST",
		data : {"id":id},
		success: function(data){
			$(".datahapus").html(data);
		}
	});
})
</script>
</body>
</html>

<?php
}else{
	header("location:index.php");
}
?>