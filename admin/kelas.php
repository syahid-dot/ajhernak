<?php 
session_start();
include_once('proses/kelas.php');
$user = new database();
if(isset($_SESSION['admin']))
{
$tampil = $user->tampil($_SESSION['sekolah']);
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
                <h3 class="card-title">                  
                  <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#tambah"><i class="fas fa-plus-circle"></i>Tambah</button>
                </h3> 
              </div><!-- /.card-header -->
              <div class="card-body">
				<span id="pesan" style="color:green;"><?php if(@$_SESSION['notif']!=""){ echo "$_SESSION[notif]"; $_SESSION['notif']=""; } ?></span>
					<table class="table table-bordered table-striped" id="datatabel">
					<thead>
						<tr>
						  <th>#</th>
						  <th>Jurusan</th>
						  <th>Jenjang</th>
						  <th>Nama Kelas</th>						  
						  <th>Action</th>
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
						  <td><?php echo $no; ?></td>
						  <td><?php echo "$row[nama_jurusan]"; ?></td>
						  <td><?php echo "Ke$row[jenjang]"; ?></td>
						  <td><?php echo "$row[nama_kelas]"; ?></td>
						  <td>
						  <a href="#edit" id="custId" data-toggle="modal" data-id="<?php echo "$row[id_kelas]";?>" title="edit"><i class="fa fa-edit"></i></a></i>&nbsp; &nbsp;
						  <a href="#hapus" data-toggle="modal" data-id="<?php echo "$row[id_kelas]";?>" title="hapus"><i class="fa fa-trash"></i></a>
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
		  <h4 class="modal-title">Input Data Kelas</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">								 
			<input type="hidden" class="form-control" id="sekolah" value="<?php echo "$_SESSION[sekolah]"; ?>">				
			<div class="mb-3 row">						  
				<label class="col-sm-2 col-form-label">Jurusan</label>
				<div class="col-sm-10">
					<select class="form-control" name="jurusan" id="jurusan" required>
						<option value="">Pilih Jurusan</option>
					<?php
						foreach($jurusan as $jrs){
					?>
						<option value="<?php echo "$jrs[id_jurusan]"; ?>"><?php echo "$jrs[nama_jurusan]"; ?></option>
					<?php
						}
					?>
					</select>
				</div>
			</div>
			<span id="notifjrs" style="color:red;display:none;">Belum ada Jurusan yang di pilih</span>
			<div class="mb-3 row">						  
				<label class="col-sm-2 col-form-label">Jenjang Kelas</label>
				<div class="col-sm-10">
					<select class="form-control" name="jenjang" id="jenjang" required>
						<option value="">Pilih Jenjang</option>
					<?php
						for($i=1; $i<=$lama['lamapendidikan']; $i++){
					?>
						<option value="<?php echo "$i"; ?>"><?php echo "$i"; ?></option>
					<?php
						}
					?>
					</select>
				</div>
			</div>
			<span id="notifjnj" style="color:red;display:none;">Belum ada Jenjang Kelas yang di pilih</span>
			<div class="mb-3 row">						  
				<label class="col-sm-2 col-form-label">Nama Kelas</label>
				<div class="col-sm-10">
					<input type="text" class="form-control kelas" name="kelas" autocomplete="off" placeholder="Nama Kelas" required>						
				</div>
			</div>
			<div class="mb-3 row">						  
				<label class="col-sm-2 col-form-label">Nama Kelas</label>
				<div class="col-sm-10">
					<input type="text" class="form-control kelas" name="kelas" autocomplete="off" placeholder="Nama Kelas" required>						
				</div>
			</div>
			<div class="mb-3 row">						  
				<label class="col-sm-2 col-form-label">Nama Kelas</label>
				<div class="col-sm-10">
					<input type="text" class="form-control kelas" name="kelas" autocomplete="off" placeholder="Nama Kelas" required>						
				</div>
			</div>
			<div class="modal-footer">
			  <span id="animasi" style="display:none;"><img src="animasi.gif" width="50px"/></span>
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
  
  <div class="modal fade" id="edit" role="dialog">
	<div class="modal-dialog">
	  <div class="modal-content">
		<div class="modal-header">
		  <h4 class="modal-title">Edit Data Kelas</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">
			<div class="dataedit"></div>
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

<script type="text/javascript">
$("#pesan").fadeOut(5000);
$("#simpan").click(function(){	
	var sekolah = $("#sekolah").val();
	var jurusan = $("#jurusan").val();
	var jenjang = $("#jenjang").val();
	var kelas = [];   
	$(".kelas").each(function(){
		kelas.push(this.value);
	});
if(jurusan.length==""){
    $("#notifjrs").show();
    $("#notifjrs").fadeOut(3000);
}else if(jenjang.length==""){
    $("#notifjnj").show();
    $("#notifjnj").fadeOut(3000);
}else{
	$("#simpan").prop("disabled",true);
	$("#animasi").show();
	$.ajax({
		url : "kelascrud.php",
		method : "POST",
		data : {						
			"sekolah":sekolah,
			"jurusan":jurusan,
			"jenjang":jenjang,
			"kelas":kelas,
			"status":"simpan"
		},
		success: function(data){
			window.location = "kelas.php"		
		}
	});
}
})
$('#edit').on('show.bs.modal', function (e) {
var rowid = $(e.relatedTarget).data('id');
	$.ajax({
		url : "kelasedit.php",
		method : "POST",
		data : {"id":rowid},
		success: function(data){
			$(".dataedit").html(data);		
		}
	})
})
$('#hapus').on('show.bs.modal', function (e) {
var rowid = $(e.relatedTarget).data('id');
	$.ajax({
		url : "kelashapus.php",
		method : "POST",
		data : {"id":rowid},
		success: function(data){
			$(".datahapus").html(data);		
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