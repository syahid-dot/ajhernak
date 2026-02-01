<?php 
session_start();
include_once('proses/jabatan.php');
$user = new database();
if(isset($_SESSION['admin']))
{
$tampil = $user->tampilguru($_SESSION['sekolah']);
$guru = $user->guru($_SESSION['sekolah']);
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
              <li class="breadcrumb-item active">Jabatan Guru</li>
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
          <section class="col-lg-10 connectedSortable">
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
							<th>Nama Guru</th>
							<th>Jabatan</th>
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
							<td><?php echo "$row[nama_guru]"; ?></td>						
							<td><?php echo "$row[nama_jbt]"; ?></td>						
							<td>
								<a href="#edit" id="custId" data-toggle="modal" data-id="<?php echo "$row[id_jabatanguru]";?>"><i class="fas fa-pen"></i></a>/.\
								<a href="#" class="hapus" data-id="<?php echo "$row[id_jabatanguru]#$row[nama_guru]#$row[nama_jbt]"; ?>"><i class="fas fa-trash"></i></a>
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
		 <!-- right col (We are only adding the ID to make the widgets sortable)-->
          <section class="col-lg-2">           
            <!-- Calendar -->
            <div class="card">
              <div class="card-header border-0">
                <h3 class="card-title">
                  <i class="far fa-calendar-alt"></i>
                  Catatan
                </h3>                
              </div>
              <!-- /.card-header -->
              <div class="card-body pt-0">
                <h6><a href="#">History Jabatan</a></h6>
                <h6><a href="jabatan.php">Input Jabatan</a></h6>                
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </section>
          <!-- right col -->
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
		  <h4 class="modal-title">Input Jabatan Guru</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">
		<?php
		if(($_SESSION['idtapel']!="")and($_SESSION['idsms']!="")){
		?>
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Nama Guru</label>
				<div class="col-sm-10">
				<select class="form-control" name="guru" id="guru" required>
					<option value="">Pilih Guru</option>
					<?php
						foreach($guru as $gr){
					?>
					<option value="<?php echo "$gr[id_guru]"; ?>"><?php echo "$gr[kode_guru]#$gr[nama_guru]"; ?></option>
					<?php
					}
					?>
				</select>
				</div>
			</div>
			<span id="notifnama" style="color:red;display:none;">Guru Belum Dipilih</span>
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Jabatan</label>
				<div class="col-sm-10">
				<select class="form-control" name="jabatan" id="jabatan" required>
					<option value="">Pilih Jabatan</option>
					<?php
						foreach($jabatan as $jb){
					?>
					<option value="<?php echo "$jb[id_jbt]"; ?>"><?php echo "$jb[nama_jbt]"; ?></option>
					<?php
					}
					?>
				</select>
				</div>
			</div>
			<span id="notifjaba" style="color:red;display:none;">Jabatan Belum Dipilih</span>			
			<div class="modal-footer">
			  <span id="animasix" style="display:none;"><img src="animasi.gif" width="50px"/></span>
			  <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
			  <button type="submit" class="btn btn-primary" id="simpan">Simpan</button>
			</div>
		<?php
		}else{
			echo "<h6>Tapel Dan Semester Belum Diatur..!</br>Atur Dulu, Jika Sudah Diatur, Keluar Dari Aplikasi</h6>";
		}
		?>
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
		  <h4 class="modal-title">Edit Jabatan Guru</h4>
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
			<input type="hidden" id="aidi">
			Nama Guru : <span id="nyamah"></span></br>
			Jabatan : <span id="nyamah1"></span>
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
<!-- Select 2 -->
<script src="../plugins/js/select2.min.js"></script>
<script type="text/javascript">
$("#pesan").fadeOut(5000);
$("#guru").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Guru"
});
$("#simpan").click(function(){
	var nama = $("#guru").val();
	var jabatan = $("#jabatan").val();
if(nama.length==""){
    $("#notifnama").show();
    $("#notifnama").fadeOut(3000);
}else if(jabatan.length==""){
    $("#notifjaba").show();
    $("#notifjaba").fadeOut(3000);
}else{
	$("#simpan").prop("disabled",true);
	$("#animasix").show();
	$.ajax({
		url : "jabatancrud.php",
		method : "POST",
		data : {"nama":nama, "jabatan":jabatan, "status":"simpanguru"},
		success: function(data){
			window.location = "jabatanguru.php"		
		}
	});
}
})
$('#edit').on('show.bs.modal', function (e) {
var rowid = $(e.relatedTarget).data('id');
	$.ajax({
		url : "jabatanguruedit.php",
		method : "POST",
		data : {"id":rowid},
		success: function(data){
			$(".dataedit").html(data);		
		}
	})
})
$(".hapus").click(function() {
var rowid = $(this).data('id');
var tmp = rowid.split("#");
	$("#hapus").modal("show");
	$('#aidi').val(tmp[0]);	
	$('#nyamah').html(tmp[1]);	
	$('#nyamah1').html(tmp[2]);	
})
$("#hapusx").click(function() {
$("#hapusx").prop("disabled",true);
$("#animasiz").show();
var id = $('#aidi').val();	
	$.ajax({
		url : "jabatancrud.php",
		method : "POST",
		data : {"id":id, "status":"hapusguru"},
		success: function(data){
			window.location = "jabatanguru.php"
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