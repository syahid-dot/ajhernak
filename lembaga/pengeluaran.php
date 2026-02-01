<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/pengeluaran.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$tgl = date("Y-m-d");
$keluar = $koneksi->keluar($_SESSION['idlem']);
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
              <li class="breadcrumb-item active">Pengeluaran</li>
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
							<th>Pengeluaran</th>
							<th>Tanggal</th>
							<th>Nominal</th>
							<th>Keterangan</th>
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
							<td><?php echo "$tmp[jeniskeluar]"; ?></td>
							<td><?php echo "$tmp[tanggal]"; ?></td>
							<td><?php echo "Rp " . number_format($tmp['nominal'],0,',','.'); ?></td>
							<td><?php echo "$tmp[keterangan]"; ?></td>
							<td><a href="#" class="hapus" data-id="<?php echo "$tmp[id_keluar]"; ?>"><i class="fas fa-trash"></i></a></td>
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
		  <h4 class="modal-title">Input Pengeluaran</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Pengeluaran</label>
				<div class="col-sm-10">
				  <select class="form-control" name="keluar" id="keluar" required>
					<option value="">Pilih Pengeluaran</option>
				<?php
					foreach($keluar as $klr){
				?>
					<option value="<?php echo "$klr[nama]"; ?>"><?php echo "$klr[nama]"; ?></option>
				<?php
					}
				?>
				  </select>
				</div>
			<span id="notifklr" style="color:red;display:none;">Jenis Pengeluaran Belum di pilih</span>
			</div>			
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Nominal</label>
				<div class="col-sm-10">
				  <input type="text" class="form-control" id="uangnya" value="0">
				</div>
			</div>
			<span id="notifung" style="color:red;display:none;">Nominal Belum Diisi</span>
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Keterangan</label>
				<div class="col-sm-10">
				  <textarea class="form-control" id="ket"></textarea>
				</div>
			</div>
			<span id="notifket" style="color:red;display:none;">Keterangan Belum Diisi</span>
			<div class="modal-footer">
			  <span id="animasi" style="display:none;"><img src="animasi.gif" width="50px"/></span>
			  <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
			  <button type="submit" class="btn btn-primary" id="simpankeluar">Simpan</button>
			</div>
		</div>		
	  </div>
	  <!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
  </div>
  <!-- /.modal -->

  <div class="modal fade" id="hapus">
	<div class="modal-dialog modal-lg">
	  <div class="modal-content">
		<div class="modal-header">
		  <h4 class="modal-title">Yakin Mau Dihapus..?</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body" id="datahapus">			  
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
$(document).ready(function() {
	function rubah(angka){
	   var reverse = angka.toString().split('').reverse().join(''),
	   ribuan = reverse.match(/\d{1,3}/g);
	   ribuan = ribuan.join('.').split('').reverse().join('');
	   return ribuan;
	}
	var rupiah = document.getElementById('uangnya');
	rupiah.addEventListener('keyup', function(e){	
		var rp = rupiah.value;	
		rupiah.value = formatRupiah(this.value, 'Rp. ');
	});
	/* Fungsi formatRupiah */
	function formatRupiah(angka, prefix){
		var number_string = angka.replace(/[^,\d]/g, '').toString(),
		split   		= number_string.split(','),
		sisa     		= split[0].length % 3,
		rupiah     		= split[0].substr(0, sisa),
		ribuan     		= split[0].substr(sisa).match(/\d{3}/gi);

		// tambahkan titik jika yang di input sudah menjadi angka ribuan
		if(ribuan){
			separator = sisa ? '.' : '';
			rupiah += separator + ribuan.join('.');
		}

		rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
		return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
	}
});
$("#pesan").fadeOut(3000);
$("#simpankeluar").click(function(){
	var klr = $("#keluar").val();	
	var ung = $("#uangnya").val();
	var ket = $("#ket").val();
if(klr.length==""){
    $("#notifklr").show();
    $("#notifklr").fadeOut(3000);
}else if(ung.length==""){
    $("#notifung").show();
    $("#notifung").fadeOut(3000);
}else if(ket.length==""){
    $("#notifket").show();
    $("#notifket").fadeOut(3000);
}else{
	$("#simpankeluar").prop("disabled",true);
	$("#animasi").show();
	$.ajax({
		url : "pengeluarancrud.php",
		method : "POST",
		data : {"keluar":klr, "uang":ung, "ket":ket, "status":"simpan"},
		success: function(data){
			window.location = "pengeluaran.php"			
		}
	});
	//$("#tambah").modal("toggle");
}
})
$(".hapus").click(function() {
var rowid = $(this).data('id');
	$("#hapus").modal("show");
	$.ajax({
		url : "pengeluaranhapus.php",
		method : "POST",
		data : {"id":rowid},
		success: function(data){
			$('#datahapus').html(data);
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