<?php 
session_start();
include_once('proses/murid.php');
$user = new database();
if(isset($_SESSION['admin']))
{
$tampil = $user->tampil($_SESSION['sekolah']);
$kelas = $user->kelas($_SESSION['sekolah']);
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
  <!-- Data Table -->
  <link rel="stylesheet" href="../dist/css/dataTable.css">
  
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
                  <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#import"><i class="fas fa-file-excel"></i>Import Excel</button>
                </h3> 
              </div><!-- /.card-header -->
              <div class="card-body">
                <div class="mb-3 row">						  
    				<label class="col-sm-2 col-form-label">Filter Kelas</label>
    				<div class="col-sm-10">
    					<select class="form-control" name="getkelas" id="getkelas" required>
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
    			</div>
                <hr>
				<span id="pesan" style="color:green;"><?php if(@$_SESSION['notif']!=""){ echo "$_SESSION[notif]"; $_SESSION['notif']=""; } ?></span>
				<div id="gettampil">
					<table class="table table-bordered table-striped" id="datatabel">
					<thead>
						<tr>
						  <th>#</th>
						  <th>Kelas</th>
						  <th>NIS</th>
						  <th>Nama Murid</th>
						  <th>Tetala</th>
						  <th>Alamat</th>
						  <th>Asal Sekolah</th>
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
						  <td><?php echo "$row[nama_kelas]"; ?></td>
						  <td><?php echo "$row[nis]"; ?></td>
						  <td><?php echo "$row[nama_murid]"; ?></td>
						  <td><?php echo "$row[tempat],$row[tanggal]" ?></td>
						  <td><?php echo "$row[alamat_murid]"; ?></td>
						  <td><?php echo "$row[asal_sekolah]"; ?></td>
						  <td>
						  <a href="#edit" id="custId" data-toggle="modal" data-id="<?php echo "$row[id_murid]";?>" title="edit"><i class="fa fa-edit"></i></a></i>&nbsp; &nbsp;
						  <a href="#hapus" data-toggle="modal" data-id="<?php echo "$row[id_murid]";?>" title="hapus"><i class="fa fa-trash"></i></a>
						  </td>
						</tr>
					<?php
					$no++;
						}
					}
					?>
					</tbody>
					</table>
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
	<div class="modal-dialog">
	  <div class="modal-content">
		<div class="modal-header">
		  <h4 class="modal-title">Input Murid</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">								 
			<input type="hidden" class="form-control" id="idsekolah" value="<?php echo "$_SESSION[sekolah]"; ?>">				
			<div class="mb-3 row">						  
				<label class="col-sm-2 col-form-label">Kelas</label>
				<div class="col-sm-10">
					<select class="form-control" name="kelas" id="kelasx" required>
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
			</div>
			<span id="notifkl" style="color:red;display:none;">Belum ada Kelas yang di pilih</span>
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">NIS</label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="**NIS" id="nis" autocomplete="off">
				</div>
			</div>
			<span id="notifni" style="color:red;display:none;">NIS Belum Diisi</span>
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Nama Murid</label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="Nama Murid" id="nama" autocomplete="off">
				</div>
			</div>
			<span id="notifnm" style="color:red;display:none;">Nama Murid Belum Diisi</span>		
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Tempat</label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="Tempat Lahir" id="tempat" autocomplete="off">
				</div>
			</div>
			<span id="notiftm" style="color:red;display:none;">Tempat Lahir Belum Diisi</span>
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Tanggal</label>
				<div class="col-sm-10">
					<input type="date" class="form-control" placeholder="Tanggal Lahir" id="tanggal" autocomplete="off">
				</div>
			</div>
			<span id="notiftg" style="color:red;display:none;">Tanggal Lahir Belum Diisi</span>
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">L/P</label>
				<div class="col-sm-10">
					<select class="form-control" id="jk">
						<option value="">Pilih Jenis Kelamin</option>
						<option value="1">Laki - Laki</option>
						<option value="0">Perempuan</option>
					</select>
				</div>
			</div>
			<span id="notifjk" style="color:red;display:none;">Jenis Kelamin Belum Dipilih</span>
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Alamat</label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="Alamat Rumah-> Domisili" id="alamat" autocomplete="off">
				</div>
			</div>
			<span id="notifal" style="color:red;display:none;">Alamat Domisili Belum Diisi</span>			
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Asal Sekolah</label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="Asal Sekolah" id="sekolah" autocomplete="off">
				</div>
			</div>
			<span id="notifse" style="color:red;display:none;">Asal Sekolah Belum Diisi</span>			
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
  
  <div class="modal fade" id="import" role="dialog">
	<div class="modal-dialog">
	  <div class="modal-content">
		<div class="modal-header">
		  <h4 class="modal-title">Import Data Murid</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">
			<form id="form-data">
			  <div class="input-group">						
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
			  </br>
			  <div class="input-group">						
				<span class="input-group-addon"><i class="fa fa-file-excel-o"></i></span>
				<input type="file" class="form-control" id="excel" name="excel">
			  </div>
			  <span id="notifex" style="color:red"></span>
			</form>
			</br>
			<a href="#" onclick="DownloadFile('Template_Murid_1.0.csv')" class="btn btn-secondary">Download Template</a></br>
		</div>
		<div class="modal-footer">		  
		  <span id="animasixy" style="display:none;"><img src="animasi.gif" width="50px"/></span>
		  <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
		  <button type="submit" class="btn btn-primary" id="proses">Simpan</button>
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
		  <h4 class="modal-title">Edit Data Murid</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">
			<div class="datamurid"></div>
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
<!-- Data Table -->
<script src="../plugins/js/dataTables.min.js"></script>
<!-- AdminLTE App -->
<script src="../dist/js/adminlte.js"></script>

<script type="text/javascript">
$("#pesan").fadeOut(5000);
$('#datatabel').DataTable();
$("#simpan").click(function(){
	var kelas = $("#kelasx").val();
	var nis = $("#nis").val();
	var nama = $("#nama").val();	
	var tempat = $("#tempat").val();
	var tanggal = $("#tanggal").val();
	var jk = $("#jk").val();
	var alamat = $("#alamat").val();
	var sekolah = $("#sekolah").val();	
if(kelas.length==""){
    $("#notifkl").show();
    $("#notifkl").fadeOut(3000);
}else if(nis.length==""){
    $("#notifni").show();
    $("#notifni").fadeOut(3000);
}else if(nama.length==""){
    $("#notifnm").show();
    $("#notifnm").fadeOut(3000);
}else if(tempat.length==""){
    $("#notiftm").show();
    $("#notiftm").fadeOut(3000);
}else if(tanggal.length==""){
    $("#notiftg").show();
    $("#notiftg").fadeOut(3000);
}else if(jk.length==""){
    $("#notifjk").show();
    $("#notifjk").fadeOut(3000);
}else if(alamat.length==""){
    $("#notifal").show();
    $("#notifal").fadeOut(3000);
}else if(sekolah.length==""){
    $("#notifse").show();
    $("#notifse").fadeOut(3000);
}else{
	$("#simpan").prop("disabled",true);
	$("#animasi").show();
	$.ajax({
		url : "muridcrud.php",
		method : "POST",
		data : {
			"kelas":kelas,
			"nis":nis,
			"nama":nama,			
			"tempat":tempat,
			"tanggal":tanggal,
			"jk":jk,
			"alamat":alamat,
			"sekolah":sekolah,			
			"status":"simpan"
		},
		success: function(data){
			window.location = "murid.php"		
		}
	});
}
})
$('#edit').on('show.bs.modal', function (e) {
var rowid = $(e.relatedTarget).data('id');
	$.ajax({
		url : "muridedit.php",
		method : "POST",
		data : {"id":rowid},
		success: function(data){
			$(".datamurid").html(data);		
		}
	})
})
$('#hapus').on('show.bs.modal', function (e) {
var rowid = $(e.relatedTarget).data('id');
	$.ajax({
		url : "muridhapus.php",
		method : "POST",
		data : {"id":rowid},
		success: function(data){
			$(".datahapus").html(data);		
		}
	})
})
function DownloadFile(fileName) {
	//Set the File URL.
	var url = "tmp/" + fileName;

	$.ajax({
		url: url,
		cache: false,
		xhr: function () {
			var xhr = new XMLHttpRequest();
			xhr.onreadystatechange = function () {
				if (xhr.readyState == 2) {
					if (xhr.status == 200) {
						xhr.responseType = "blob";
					} else {
						xhr.responseType = "text";
					}
				}
			};
			return xhr;
		},
		success: function (data) {
			//Convert the Byte Data to BLOB object.
			var blob = new Blob([data], { type: "application/octetstream" });

			//Check the Browser type and download the File.
			var isIE = false || !!document.documentMode;
			if (isIE) {
				window.navigator.msSaveBlob(blob, fileName);
			} else {
				var url = window.URL || window.webkitURL;
				link = url.createObjectURL(blob);
				var a = $("<a />");
				a.attr("download", fileName);
				a.attr("href", link);
				$("body").append(a);
				a[0].click();
				$("body").remove(a);
			}
		}
	});
};
$("#excel").change(function(){
	const fileupload= $('#excel').prop('files')[0];	
	var status = "excel";
	let formData = new FormData();
	formData.append('excel', fileupload);
	formData.append('status', status);
	$.ajax({
		url : "muridcrud.php",
		method : "POST",
		data: formData,
		cache: false,
		processData: false,
		contentType: false,
		success: function(data){
			if(data=='success'){
				$("#notifex").html("Siap Di Upload");
			}else{
				$("#notifex").html("file harus CSV");
				$("#excel").val("");
			}
					
		}
	})
})
$("#proses").click(function() {		
const nama = $('#excel').prop('files')[0];
var excel = $('#excel').val();
var kelas = $('#kelas').val();
if(excel.length==""){
	$("#notifex").html("File CSV Belum Ada");
}else if(kelas.length==""){
	$("#notifkls").show();
    $("#notifkls").fadeOut(3000);
}else{
	$("#proses").prop("disabled",true);	
	$("#animasixy").show();
	let formData = new FormData();
	formData.append('excel', nama);
	formData.append('kelas', kelas);
	formData.append('status', "import");
	$.ajax({
	  url: "muridcrud.php",
	  type: "POST",
	  data: formData,
	  cache: false,
	  processData: false,
	  contentType: false,
	  success:function(response){
		window.location = "murid.php"
	  },
	})
}
})
$("#getkelas").change(function(){
	var kelas= $('#getkelas').val();
	$.ajax({
		url : "muridjumlah.php",
		method : "POST",
		data : {"kelas":kelas},
		success: function(data){
			$("#gettampil").html(data);		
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