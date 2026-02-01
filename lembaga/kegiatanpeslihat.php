<?php 
ob_start();
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/kegiatanpes.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$lihat = $koneksi->lihat($_GET['kgt'], $_GET['kls']);
$tampil = $koneksi->lihatmurid($_GET['kls']);
$murid = $koneksi->lihattambah($_GET['kgt'], $_GET['kls']);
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
              <li class="breadcrumb-item active">Peserta Kegiatan</li>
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
			<input type="hidden" id="url" value="<?php echo "$_GET[kgt]&kls=$_GET[kls]"; ?>">		
			<input type="hidden" id="kegiatan" value="<?php echo "$_GET[kgt]"; ?>">		
			<input type="hidden" id="kelas" value="<?php echo "$_GET[kls]"; ?>">		
			<?php
			if(is_null($lihat)){
				header("location:kegiatanpes.php");
			}else{
				echo "<span>Peserta Kegiatan $lihat[nama_kegiatan] Kelas $lihat[nama_kelas]</span></br>";
			}
			if(@$_SESSION['pesan']!=""){
				echo "<span id='pesan'>$_SESSION[pesan]</span>";
			}
			$_SESSION['pesan']="";
			?>
					<table class="table table-bordered table-striped">
					<thead>
						<tr>
							<th>#</th>
							<th>Nama Peserta</th>
							<th>Hapus</th>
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
							<td><?php echo "$tmp[nama_murid]"; ?></td>							
							<td><a href="#" class="hapus" data-id="<?php echo "$tmp[id_kp]#$tmp[nama_murid]"; ?>"><i class="fas fa-trash"></i></a></td>						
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
	<div class="modal-dialog modal-lg">
	  <div class="modal-content">
		<div class="modal-header">
		  <h4 class="modal-title">Input Peserta</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Murid</label>
				<div class="col-sm-10">
					<input type="checkbox" name="semua" id="semua">Pilih Semua
				</div>
			</div>
			<div class="mb-3 row">
			<?php
			if (is_array($murid) || is_object($murid))
			{
				foreach($murid as $row){				
			?>
				<div class="col-sm-2">
					<input type="checkbox" name="murid[]" class="murid" value="<?php echo "$row[id_murid]"; ?>"><?php echo " $row[nama_murid] "; ?>
				</div>
			<?php
				}
			}else{
				echo "<h4>Murid Tidak Ada</h4>";
			}
			?>
			</div>
			<span id="notifmrd" style="color:red;display:none;">Murid Belum Ada Yang Dipilih</span>
			<div class="modal-footer">
			  <span id="animasixy" style="display:none;"><img src="animasi.gif" width="50px"/></span>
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
  
  <div class="modal fade" id="hapus">
	<div class="modal-dialog">
	  <div class="modal-content">
		<div class="modal-header">
		  <h4 class="modal-title">Yakin Mau Dihapus...?</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">
			<input type="hidden" id="aidi">
			<input type="text" id="nyamah" class="form-control" disabled>
		</div>
		<div class="modal-footer">
		  <span id="animasiy" style="display:none;"><img src="animasi.gif" width="50px"/></span>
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
$("#semua").change(function() {
	if (this.checked) {
		$(".murid").each(function() {
			this.checked=true;
		});
	} else {
		$(".murid").each(function() {
			this.checked=false;
		});
	}
});
$("#simpan").click(function(){
	var id = $("#url").val();	
	var kls = $("#kelas").val();	
	var kgt = $("#kegiatan").val();	
	var murid = new Array();	
	var mrd = $('.murid:checked');
	$('.murid:checked').each(function(){		
		murid.push($(this).val());    
	});
if(mrd.length == 0){
	$("#notifmrd").show();
	$("#notifmrd").fadeOut(3000);
}else{
	$("#simpan").prop("disabled",true);
	$("#animasixy").show();
		$.ajax({
			url : "kegiatanpescrud.php",
			method : "POST",
			data : {"kegiatan":kgt, "kelas":kls, "murid":murid, "status":"lihatsimpan"},
			success: function(data){
				window.location = "kegiatanpeslihat.php?kgt="+id;
			}
		});
	}
})
$(".hapus").click(function() {
var rowid = $(this).data('id');
var tmp = rowid.split("#");
	$("#hapus").modal("show");
	$('#aidi').val(tmp[0]);		
	$('#nyamah').val(tmp[1]);		
})
$("#hapusx").click(function() {
var id = $("#aidi").val();
var url = $("#url").val();
	$("#hapusx").prop("disabled",true);
	$("#animasiy").show();
	$.ajax({
		url : "kegiatanpescrud.php",
		method : "POST",
		data : {"id":id, "status":"hapuslihat"},
		success: function(data){
			window.location = "kegiatanpeslihat.php?kgt="+url;		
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