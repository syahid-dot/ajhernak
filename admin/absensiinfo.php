<?php 
session_start();
include_once('proses/absensi.php');
$user = new database();
if(isset($_SESSION['admin']))
{
$tampil = $user->tampilinfo($_SESSION['sekolah']);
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
              <li class="breadcrumb-item active">Data Absensi</li>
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
                <a href="absensitambah.php" class="btn btn-primary btn-sm"><i class="fas fa-plus-circle"></i>Tambah</a>
              </div><!-- /.card-header -->
              <div class="card-body">
				<span id="pesan" style="color:green;"><?php if(@$_SESSION['notif']!=""){ echo "$_SESSION[notif]"; $_SESSION['notif']=""; } ?></span>
					<table class="table table-bordered table-striped">
					<thead>
						<tr>
							<th>#</th>
							<th>Tanggal</th>
							<th>Nama Mapel</th>
							<th>Kelas</th>
							<th>Guru</th>
							<th>Lihat</th>
							<th>Hapus</th>							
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
							<td><?php echo "$row[tgl_absen_mapel]"; ?></td>						
							<td><?php echo "$row[nama_mapel]"; ?></td>						
							<td><?php echo "$row[nama_kelas]"; ?></td>				
							<td><?php echo "$row[status]"; ?></td>				
							<td><a href="absensilihat.php?tgl=<?php echo "$row[tgl_absen_mapel]&mpl=$row[id_mapel]&kls=$row[id_kelas]"; ?>">Lihat</a></td>
							<td><a href="#" class="hapus" data-id="<?php echo "$row[tgl_absen_mapel]#$row[id_mapel]#$row[id_kelas]#$row[nama_mapel]#$row[nama_kelas]"; ?>">Hapus</a></td>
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
  
 <div class="modal fade" id="hapus">
	<div class="modal-dialog">
	  <div class="modal-content">
		<div class="modal-header">
		  <h4 class="modal-title">Hapus Data Absensi</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">
			<input type="hidden" id="tgl">
			<input type="hidden" id="mpl">
			<input type="hidden" id="kls">
			<p id="tanggal"></p>
			<p id="mapel"></p>
			<p id="kelas"></p>
		</div>
		<div class="modal-footer">
			<span id="animasixy" style="display:none;"><img src="animasi.gif" width="50px"/></span>
			<button type="button" class="btn btn-warning" data-dismiss="modal">Tutup</button>
			<button type="submit" class="btn btn-danger" id="konfirmasi">Hapus</button>
		</div>		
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
<script type="text/javascript">
$(document).ready(function() {
	$('.hapus').click(function () {
		var rowid = $(this).data('id');
		var tmp = rowid.split("#");		
		$('#tgl').val(tmp[0]);		
		$('#mpl').val(tmp[1]);
		$('#kls').val(tmp[2]);
		$('#tanggal').html("Tanggal : "+tmp[0]);
		$('#mapel').html("Mapel : "+tmp[3]);
		$('#kelas').html("Kelas : "+tmp[4]);
		$("#hapus").modal("show");		
	});
})
$(document).ready(function() {
	$('#konfirmasi').click(function () {
		$("#animasixy").show();
		var tgl = $('#tgl').val();		
		var mpl = $('#mpl').val();
		var kls = $('#kls').val();	
		$.ajax({
			type : 'post',
			url : 'absensicrud.php',
			data :  'tanggal='+tgl+'&mapel='+mpl+'&kelas='+kls,
			success : function(data){
				window.location = "absensiinfo.php"
			}
		});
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