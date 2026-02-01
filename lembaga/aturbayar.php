<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/aturbayar.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$tgl = date("Y-m-d");
$tampil = $koneksi->tampil($_SESSION['idlem'], $_SESSION['idtapel']);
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
              <li class="breadcrumb-item active">Pembayaran</li>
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
                <h3 class="card-title">                  
                  <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#tambah"><i class="fas fa-plus-circle"></i>Tambah</button>
                </h3>                
              </div><!-- /.card-header -->
              <div class="card-body">
			<?php
			if(@$_SESSION['pesan']!=""){
				echo "<span id='pesan'>$_SESSION[pesan]</span>";
			}
			$_SESSION['pesan']="";
			?>
					<table class="table table-bordered table-striped">
					<thead>
						<tr>
							<th>#</th>
							<th>Pembayaran</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
					<?php
					$no=1;
					if (is_array($tampil) || is_object($tampil))
					{
					foreach($tampil as $tmp){
					?>
						<tr>
							<td><?php echo "$no"; ?></td>
							<td><?php echo "$tmp[nama_bayar]"; ?></td>
							<td>
								<a href="#" class="edit" data-id="<?php echo "$tmp[id_bayar]-$tmp[nama_bayar]"; ?>"><i class="fas fa-pen"></i></a>/.\
								<a href="#" class="hapus" data-id="<?php echo "$tmp[id_bayar]-$tmp[nama_bayar]"; ?>"><i class="fas fa-trash"></i></a>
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
		  <h4 class="modal-title">Input Pengaturan</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">			
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Nama</label>
				<div class="col-sm-10">
				  <input type="text" class="form-control" id="nama" placeholder="Nama Pembayaran">
				</div>
			</div>
			<span id="notifnama" style="color:red;display:none;">Nama Pembayaran Belum Diisi</span>			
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
		  <h4 class="modal-title">Data Pembayaran</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">
			<input type="hidden" id="aidi">
			<input type="text" id="nyamah" class="form-control" placeholder="Nama Pembayaran">
		</div>
		<span id="notifedit" style="color:red;display:none;">Nama Pembayaran Belum Diisi</span>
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
		  <h4 class="modal-title">Yakin Mau Dihapus..?</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">
			<span id="datahapus"></span>
			<input type="hidden" id="id">
		</div>
		<div class="modal-footer">
		  <span id="animasiz" style="display:none;"><img src="animasi.gif" width="50px"/></span>
		  <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
		  <button type="submit" class="btn btn-primary" id="hapusx">Hapus</button>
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
$("#pesan").fadeOut(3000);
$("#simpan").click(function(){
	var nama = $("#nama").val();
if(nama.length==""){
    $("#notifnama").show();
    $("#notifnama").fadeOut(3000);
}else{
	$("#simpan").prop("disabled",true);
	$("#animasix").show();
	$.ajax({
		url : "aturbayarcrud.php",
		method : "POST",
		data : {"nama":nama, "status":"simpan"},
		success: function(data){
			window.location = "aturbayar.php"			
		}
	});
}
})
$(".edit").click(function() {
var rowid = $(this).data('id');
var tmp = rowid.split("-");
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
			url : "aturbayarcrud.php",
			method : "POST",
			data : {"id":id, "nama":nama, "status":"edit"},
			success: function(data){
				window.location = "aturbayar.php"			
			}
		});
	}
})
$(".hapus").click(function() {
var rowid = $(this).data('id');
var tmp = rowid.split("-");
	$("#hapus").modal("show");
	$('#id').val(tmp[0]);		
	$('#datahapus').html(tmp[1]);		
})
$("#hapusx").click(function() {
var id = $("#id").val();
$("#hapusx").prop("disabled",true);
$("#animasiz").show();
	$.ajax({
		url : "aturbayarcrud.php",
		method : "POST",
		data : {"id":id, "status":"hapus"},
		success: function(data){
			window.location = "aturbayar.php"			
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