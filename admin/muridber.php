<?php 
session_start();
include_once('proses/murid.php');
$user = new database();
if(isset($_SESSION['admin']))
{
$berhenti = $user->berhenti($_SESSION['sekolah']);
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
              <li class="breadcrumb-item active">Data Murid</li>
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
						  <th>NIS</th>
						  <th>Nama Murid</th>
						  <th>Alamat</th>
						  <th>Tgl Berhenti</th>
						  <th>Alasan</th>
						</tr>
					</thead>
					<tbody>
					<?php
					$no=1;
					if (is_array($berhenti) || is_object($berhenti))
					{
					foreach($berhenti as $row){
					?>
						<tr>
						  <td><?php echo $no; ?></td>
						  <td><?php echo "$row[nis]"; ?></td>
						  <td><?php echo "$row[nama_murid]"; ?></td>
						  <td><?php echo "$row[alamat_murid]"; ?></td>
						  <td><?php echo "$row[tanggal]"; ?></td>
						  <td><?php echo "$row[keterangan]"; ?></td>						 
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
		  <h4 class="modal-title">Input Murid Berhenti</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">								 			
			<div class="mb-3 row">
				<select class="form-control nama" id="nama">
					<option value="">Pilih Murid</option>					
				<?php
					foreach($tampil as $br){
						echo "<option value='$br[id_murid]'>$br[nama_murid] .::. $br[nama_kelas] .::. $br[alamat_murid]</option>";
					}
				?>
				</select>		
			</div>
			<span id="notifnm" style="color:red;display:none;">Nama Murid Belum Diisi</span>
			<div class="mb-3 row">
				<input type="text" id="alasan" class="form-control" placeholder="Alasan Berhenti">
			</div>
			<div class="mb-3 row">
				<input type="checkbox" id="cek">Proses Ini Mengakibatkan Data Absensi Ataupun Data Lainnya Yang Sedang Berjalan Terhapus
			</div>
			<span id="notifck" style="color:red;display:none;">Centang Dulu</span>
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
$("#nama").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Murid"
});
$("#simpan").click(function(){	
	var nama = $("#nama").val();	
	var alasan = $("#alasan").val();	
	var cek = $('#cek:checked');	
if(nama.length==""){
    $("#notifnm").show();
    $("#notifnm").fadeOut(3000);
}else if(cek.length==0){
    $("#notifck").show();
    $("#notifck").fadeOut(3000);
}else{
	$("#simpan").prop("disabled",true);
	$("#animasi").show();
	$.ajax({
		url : "muridcrud.php",
		method : "POST",
		data : {			
			"nama":nama,						
			"alasan":alasan,						
			"status":"hapusber"
		},
		success: function(data){
			window.location = "muridber.php"		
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