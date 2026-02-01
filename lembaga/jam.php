<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/jam.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$hari = $koneksi->hari();
$tampil = $koneksi->tampil($_SESSION['idlem']);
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
              <li class="breadcrumb-item active">Data Jam</li>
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
			if(@$_SESSION['notif']!=""){
				echo "<span id='pesan'>$_SESSION[notif]</span>";
			}
			$_SESSION['notif']="";		
		?>
			  <div class="row">
		<?php
			if (is_array($tampil) || is_object($tampil))
			{
			foreach($tampil as $row){	
		?>
				<section class="col-lg-4">
					<table class="table table-responsive">
					<tr align="center">
						<td colspan="3"><?php echo "$row[nama_hari]"; ?></td>
					</tr>
				<?php
				$jam = $koneksi->jam($row['id_hari'], $_SESSION['idlem']);
				if (is_array($jam) || is_object($jam))
				{
				foreach($jam as $rows){	
				?>
					<tr>
						<td><?php echo "$rows[nama_jam]"; ?></td>
						<td><?php echo "$rows[jam_awal]"; ?></td>
						<td><?php echo "$rows[jam_akhir]"; ?></td>
						<td>
						  <a href="#edit" id="custId" data-toggle="modal" data-id="<?php echo "$rows[id_jam]";?>" title="edit"><i class="fa fa-edit"></i></a>&nbsp; &nbsp;
						  <a href="#hapus" id="custId" data-toggle="modal" data-id="<?php echo "$rows[id_jam]";?>" title="hapus"><i class="fa fa-trash"></i></a>
						</td>
					</tr>
				<?php
					}
				}
				?>
					</table>
				</section>				
		<?php
			}
		}
		?>
              </div>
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
		  <h4 class="modal-title">Form Input Jam</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">
		<!-- Main row -->
        <div class="row">
			<section class="col-lg-5">
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Hari</label>
				<div class="col-sm-10">
				<select id="hari" class="form-control">
					<option value="">Pilih Hari</option>
					<?php	
					foreach($hari as $row){
					?>
						<option value="<?php echo "$row[id_hari]" ?>"><?php echo "$row[nama_hari]" ?></option>
					<?php
					}
					?>
				</select>
				</div>
			<span id="notifhr" style="color:red;display:none;">Nama Hari Belum Dipilih</span>
			</div>
			</section>
			<section class="col-lg-5">
			<div class="mb-3 row">
				<div class="col-sm-9">
					<input type="hidden" id="guru" value="<?php echo "$_SESSION[idguru]"; ?>">				
					<input type="hidden" id="lembaga" value="<?php echo "$_SESSION[idlem]"; ?>">				
					<input type="number" class="form-control" placeholder="Jumlah Jam" id="jum" autocomplete="off" required>				
				</div>
				<label class="col-sm-3 btn btn-default"><a href="#" id="jumjam">PROSES</a></label>
			<span id="notifjml" style="color:red;display:none;">Jumlah Jam Belum Diisi</span>
			</div>
			</section>			
        </div>		
		<div id="jmljum" style="display:none;"></div>
	  </div>
	  </br>
	  <div class="modal-footer">
		<span id="animasi" style="display:none;"><img src="animasi.gif" width="50px"/></span>
		<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
		<button type="submit" id="simpan" class="btn btn-primary" disabled>Simpan</button>
	  </div>
		</div>
	  </div>
	  <!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->	
	
	<div class="modal fade" id="edit" role="dialog">
		<div class="modal-dialog" role="document">
			<div class="modal-content" style="border-top-color:#00c0ef; border-top-style:solid; border-width:5px;">
				<div class="modal-header">
					 <h4 class="modal-title">Form Edit Jam</h4>
					  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					  </button>
				</div>
				<div class="modal-body">
					<div class="fetched-data"></div>
				</div>
			</div>
		</div>
	</div>
	
	<div class="modal fade" id="hapus" role="dialog">
		<div class="modal-dialog" role="document">
			<div class="modal-content" style="border-top-color:#00c0ef; border-top-style:solid; border-width:5px;">
				<div class="modal-header">
					<h4 class="modal-title">Hapus Jam</h4>
					  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					  </button>
				</div>
				<div class="modal-body">
					<div class="hapusjam"></div>
				</div>
			</div>
		</div>
	</div>	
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
<!-- inputmask -->
<script src="../plugins/js/inputmask.js"></script>
<script type="text/javascript">
$(document).ready(function(){
$("#pesan").fadeOut(3000);	
	$("#hari").change(function() {
		$("#jum").val("");
		$("#simpan").prop("disabled",true);
		$("#jmljum").hide();
	});
	$("#jumjam").click(function(){
		var jam = $("#jum").val();
		if(jam<1){
			$("#notifjml").show();
			$("#notifjml").fadeOut(3000);
		}else{
		$("#simpan").prop("disabled",false);
		$("#jmljum").show();		
		var hari = $("#hari").val();
		var jum = $("#jum").val();
		$.ajax({
		  url: "jamtambah.php",
		  type: "POST",
		  data: {
			  "hari": hari,			 
			  "jum": jum		 
		  },
		  success:function(data){
			$("#jmljum").html(data);
		  }
		});
		}
	})
});

$('#simpan').click(function() {	
	var hari = $("#hari").val();
	var guru = $("#guru").val();
	var lmbg = $("#lembaga").val();
	var nama = [];
    $('.nama').each(function(){
       nama.push($(this).val());
    });
	let cek1; let cek2;
	let ada; let aku;
	
	var jamnya = [];
    $('.jamnya').each(function(){
		 cek1 = $(this).val().length;
		if(cek1==5){
			jamnya.push($(this).val());			
		}else{		
			 ada = 1;
		}
    });	
	var jamnya1 = [];
    $('.jamnya1').each(function(){
		 cek2 = $(this).val().length;
		if(cek2==5){
			jamnya1.push($(this).val());
		}else{			 
			 aku=1;
		}
    });
	if(ada==1){
		$("#notifjam").show();
		$("#notifjam").fadeOut(3000);
	}else if(aku==1){
		$("#notifjam").show();
		$("#notifjam").fadeOut(3000);
	}else{
	$("#simpan").prop("disabled",true);
	$("#animasi").show();
	$.ajax({
	  url: "jamcrud.php",
	  type: "POST",
	  data: {
		  "hari": hari,	 
		  "guru": guru,	 
		  "lembaga": lmbg,	 
		  "nama": nama,			 
		  "jamnya": jamnya,			 
		  "jamnya1": jamnya1,			 
		  "status": "simpan"		 
		},
		  success:function(data){			
			window.location.href = "jam.php";			
			},
		})
	}
})
$(document).ready(function(){
$('#edit').on('show.bs.modal', function (e) {
	var rowid = $(e.relatedTarget).data('id');
	//menggunakan fungsi ajax untuk pengambilan data
	$("#awal1").mask('00:00');
	$("#akhir1").mask('00:00');
	$.ajax({
		type : 'post',
		url : 'jamedit.php',
		data :  'rowid='+ rowid,
		success : function(data){
		$('.fetched-data').html(data);//menampilkan data ke dalam modal
		}
	});
 });
});
$('#hapus').on('show.bs.modal', function (e) {
	var rowid = $(e.relatedTarget).data('id');
	//menggunakan fungsi ajax untuk pengambilan data
	$.ajax({
		type : 'post',
		url : 'jamhapus.php',
		data :  'rowid='+ rowid,
		success : function(data){
		$('.hapusjam').html(data);//menampilkan data ke dalam modal
		}
	});
 });
</script>
</body>
</html>

<?php
}else{
	header("location:../index.php");
}
?>