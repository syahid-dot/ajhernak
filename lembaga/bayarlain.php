<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/bayarlain.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$tgl = date("Y-m-d");
$bayar = $koneksi->bayar($_SESSION['idlem']);
$kelas = $koneksi->kelas($_SESSION['idlem']);
$tampil = $koneksi->tampil($_SESSION['idlem'], $tgl);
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
              <li class="breadcrumb-item active">Pembayaran Lain-lain</li>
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
          <section class="col-lg-10">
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
							<th>Nama Murid</th>
							<th>Kelas</th>
							<th>Nominal</th>
							<th>Keterangan</th>
							<th>Hapus</th>
							<th>Cetak</th>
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
							<td><?php echo "$tmp[jenismasuk]"; ?></td>
							<td><?php echo "$tmp[nama_murid]"; ?></td>
							<td><?php echo "$tmp[nama_kelas]"; ?></td>
							<td><?php echo "Rp " . number_format($tmp['nominal'],0,',','.'); ?></td>
							<td><?php echo "$tmp[keterangan]"; ?></td>
							<td><a href="#" class="hapus" data-id="<?php echo "$tmp[id_pemasukan]"; ?>"><i class="fas fa-trash"></i></a></td>
							<td><a href="#" class="cetak" data-id="<?php echo "$tmp[id_pemasukan]"; ?>"><i class="fas fa-print"></i></a></td>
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
                <h6>Rekap Pembayaran</h6>
                <h6>Cetak Pembayaran</h6>
                <h6>Detail Pembayaran</h6>
                <h6>Silahkan Klik Tombol Info</h6>
                <a href="spp_info.php" class="btn btn-primary"><i class="fas fa-info-circle"></i>Info</a>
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
		  <h4 class="modal-title">Input Pembayaran</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Pembayaran</label>
				<div class="col-sm-10">
				  <select class="form-control" name="bayar" id="bayar" required>
					<option value="">Pilih Pembayaran</option>
				<?php
					foreach($bayar as $byr){
				?>
					<option value="<?php echo "$byr[id_bayar]-$byr[nama_bayar]"; ?>"><?php echo "$byr[nama_bayar]"; ?></option>
				<?php
					}
				?>
				  </select>
				</div>
			<span id="notifbyr" style="color:red;display:none;">Jenis Pembayaran Belum di pilih</span>
			</div>
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Kelas</label>
				<div class="col-sm-10">
				  <select class="form-control" name="kelas" id="kelas" required>
					<option value="">Pilih Kelas</option>
				<?php
					foreach($kelas as $kls){
				?>
					<option value="<?php echo "$kls[id_kelas]"; ?>"><?php echo "$kls[nama_kelas]"; ?></option>
				<?php
					}
				?>
				  </select>
				</div>
			<span id="notifkls" style="color:red;display:none;">Belum ada Kelas yang di pilih</span>
			<span id="animasikls" style="display:none;"><img src="animasi.gif" width="50px"/></span>
			</div>
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Murid</label>
				<div class="col-sm-10" id="datamurid">
				  <select class="form-control" name="murid" id="murid" required>
					<option value="">Pilih Murid</option>				
				  </select>
				</div>
			<span id="notifmrd" style="color:red;display:none;">Belum ada Murid yang di pilih</span>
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
			  <button type="submit" class="btn btn-primary" id="simpanbayar">Simpan</button>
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
<!-- Select 2 -->
<script src="../plugins/js/select2.min.js"></script>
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
$("#kelas").change(function(){
	$("#animasikls").show();
	var kls = $("#kelas").val();
	// Menggunakan ajax untuk mengirim dan dan menerima data dari server
	$.ajax({
		url : "bayarlain_getmurid.php",
		method : "POST",
		data : {"kls":kls},
		success: function(data){
			$("#animasikls").hide();
			$('#datamurid').html(data);
		}
	});
});
$("#simpanbayar").click(function(){
	var byr = $("#bayar").val();
	var kls = $("#kelas").val();
	var mrd = $("#murid").val();
	var ung = $("#uangnya").val();
	var ket = $("#ket").val();
if(byr.length==""){
    $("#notifbyr").show();
    $("#notifbyr").fadeOut(3000);
}else if(kls.length==""){
    $("#notifkls").show();
    $("#notifkls").fadeOut(3000);
}else if(mrd.length==""){
    $("#notifmrd").show();
    $("#notifmrd").fadeOut(3000);
}else if(ung.length==""){
    $("#notifung").show();
    $("#notifung").fadeOut(3000);
}else if(ket.length==""){
    $("#notifket").show();
    $("#notifket").fadeOut(3000);
}else{
	$("#simpanbayar").prop("disabled",true);
	$("#animasi").show();
	$.ajax({
		url : "bayarlaincrud.php",
		method : "POST",
		data : {"bayar":byr, "kls":kls, "mrd":mrd, "uang":ung, "ket":ket, "status":"simpan"},
		success: function(data){
			window.location = "bayarlain.php"			
		}
	});
	//$("#tambah").modal("toggle");
}
})
$(".cetak").click(function() {
var rowid = $(this).data('id');
	$.ajax({
		url : "bayarlaincetak.php",
		method : "POST",
		data : {"id":rowid},
		success: function(data){
			printWindow = window.open('');
			printWindow.document.write(data);
			printWindow.print();		
			printWindow.close();
		}
	});
})
$(".hapus").click(function() {
var rowid = $(this).data('id');
	$("#hapus").modal("show");
	$.ajax({
		url : "bayarlainhapus.php",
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