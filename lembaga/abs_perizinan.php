<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/abs_perizinan.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$kelas = $koneksi->kelas($_SESSION['idguru']);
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
                  <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#tambah"><i class="fas fa-plus-circle"></i>Buat Perizinan</button>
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
							<th>Nama Murid</th>
							<th>Kelas</th>
							<th>Status</th>
							<th>Keterangan</th>
							<th>Waktu</th>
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
							<td><?php echo "$tmp[nama_murid]"; ?></td>
							<td><?php echo "$tmp[nama_kelas]"; ?></td>							
							<td><?php echo "$tmp[statusx]"; ?></td>							
							<td><?php echo "$tmp[keterangan]"; ?></td>							
							<td><?php echo "$tmp[dari] s/d $tmp[sampai]"; ?></td>							
							<td>
								<a href="#" class="hapus" data-id="<?php echo "$tmp[id_perizinan]#$tmp[nama_murid]#$tmp[nama_kelas]"; ?>"><i class="fas fa-trash"></i></a>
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
	<div class="modal-dialog modal-lg">
	  <div class="modal-content">
		<div class="modal-header">
		  <h4 class="modal-title">Input Perizinan</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Kelas</label>
				<div class="col-sm-10">
				<select class="form-control" id="kelas">
					<option value="">Pilih kelas</option>					
				<?php
					foreach($kelas as $kls){
						echo "<option value='$kls[id_kelas]'>$kls[nama_kelas]</option>";
					}
				?>
				</select>		
				</div>
			<span id="animasixx" style="display:none;"><img src="animasi.gif" width="50px"/></span>
			</div>
			<span id="notifkls" style="color:red;display:none;">Nama Kelas Belum Dipilih</span>			
			<div class="datamurid">		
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
			<input type="hidden" id="idizin">
			<p id="murid"></p>
			<p id="kelasx"></p>
		</div>
		<div class="modal-footer">
			<span id="animasiz" style="display:none;"><img src="animasi.gif" width="50px"/></span>
			<button type="button" class="btn btn-warning" data-dismiss="modal">Tutup</button>
			<button type="submit" class="btn btn-danger" id="konfirmasi">Hapus</button>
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
$("#kelas").change(function(){
	var kls = $("#kelas").val();
	if(kls.length!=""){
	$("#animasixx").show();
		$.ajax({
			url : "abs_perizinanmurid.php",
			method : "POST",
			data : '&kls='+kls,
			success: function(data){
				$("#animasixx").hide();
				$('.datamurid').html(data);
			}
		})
	}
});
$("#simpan").click(function(){
	var kelas = $("#kelas").val();
	var murid = new Array();	
	var mrd = $('.murid:checked');
	$('.murid:checked').each(function(){		
		murid.push($(this).val());    
	});
	var status = $("#status").val();
	var keterangan = $("#keterangan").val();
	var dari = $("#dari").val();
	var sampai = $("#sampai").val();
if(kelas.length==""){
    $("#notifkls").show();
    $("#notifkls").fadeOut(3000);
}else if(mrd.length == 0){
	$("#notifmrd").show();
	$("#notifmrd").fadeOut(3000);
}else if(status.length == 0){
	$("#notifsts").show();
	$("#notifsts").fadeOut(3000);
}else if(keterangan.length == 0){
	$("#notifket").show();
	$("#notifket").fadeOut(3000);
}else if(dari.length == 0){
	$("#notifdari").show();
	$("#notifdari").fadeOut(3000);
}else if(sampai.length == 0){
	$("#notifsampai").show();
	$("#notifsampai").fadeOut(3000);
}else{
	$("#simpan").prop("disabled",true);
	$("#animasix").show();
	$.ajax({
		url : "abs_perizinancrud.php",
		method : "POST",
		data : {"kelas":kelas, "murid":murid, "statusx":status, "keterangan":keterangan, "dari":dari, "sampai":sampai, "status":"simpan"},
		success: function(data){
			window.location = "abs_perizinan.php"		
		}
	});
}
})
$(".hapus").click(function() {
	var rowid = $(this).data('id');
	var tmp = rowid.split("#");	
	$('#idizin').val(tmp[0]);		
	$('#murid').html("Nama : "+tmp[1]);
	$('#kelasx').html("Kelas : "+tmp[2]);
	$("#hapus").modal("show");	
})
$("#konfirmasi").click(function() {
var id = $("#idizin").val();
	$("#konfirmasi").prop("disabled",true);
	$("#animasiz").show();
	$.ajax({
		url : "abs_perizinancrud.php",
		method : "POST",
		data : {"id":id, "status":"hapus"},
		success: function(data){
			window.location = "abs_perizinan.php";
		}
	})
})
</script>
</body>
</html>

<?php
}else{
	header("location:../index.php");
}
?>