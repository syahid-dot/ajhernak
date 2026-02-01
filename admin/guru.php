<?php 
session_start();
include_once('proses/guru.php');
$user = new database();
if(isset($_SESSION['admin']))
{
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
              <li class="breadcrumb-item active">Data Guru</li>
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
				<span id="pesan" style="color:green;"><?php if(@$_SESSION['notif']!=""){ echo "$_SESSION[notif]"; $_SESSION['notif']=""; } ?></span>
					<table class="table table-bordered table-striped">
					<thead>
						<tr>
						  <th>#</th>
						  <th>Nama Guru</th>
						  <th>Tetala</th>
						  <th>Alamat</th>
						  <th>Kampus</th>
						  <th>Username</th>
						  <th>Password</th>
						  <th>Url</th>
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
						  <td><?php echo "$row[nama_guru]"; ?></td>
						  <td><?php echo "$row[tempat],$row[tgl_lahir]" ?></td>
						  <td><?php echo "$row[alamat]"; ?></td>
						  <td><?php echo "$row[kampus]"; ?></td>
						  <td><?php echo "$row[username]"; ?></td>
						  <td><?php echo "$row[password]"; ?></td>
						  <td>
						  <a href="#" class="copy" data-id="<?php echo "$row[nama_guru]#$row[username]#$row[password]#$row[url]";?>" title="url"><i class="fas fa-copy"></i></a></i>&nbsp; &nbsp;
						  </td>
						  <td>
						  <a href="#edit" id="custId" data-toggle="modal" data-id="<?php echo "$row[id_guru]";?>" title="edit"><i class="fa fa-edit"></i></a></i>&nbsp; &nbsp;
						  <a href="#hapus" data-toggle="modal" data-id="<?php echo "$row[id_guru]";?>" title="hapus"><i class="fa fa-trash"></i></a>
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
		  <h4 class="modal-title">Input Guru</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">								 
			<input type="hidden" class="form-control" id="idsekolah" value="<?php echo "$_SESSION[sekolah]"; ?>">				
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Kode Guru</label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="**Kode Yayasan/Kode GTT/NIP, (Kode Internal Sekolah)" id="kode" autocomplete="off">
				</div>
			</div>
			<span id="notifkd" style="color:red;display:none;">Kode Guru Belum Diisi</span>
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Nama Guru</label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="Nama Guru" id="nama" autocomplete="off">
				</div>
			</div>
			<span id="notifnm" style="color:red;display:none;">Nama Guru Belum Diisi</span>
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
				<label class="col-sm-2 col-form-label">Alamat</label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="Alamat Rumah-> Domisili" id="alamat" autocomplete="off">
				</div>
			</div>
			<span id="notifal" style="color:red;display:none;">Alamat Domisili Belum Diisi</span>
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Pendidikan</label>
				<div class="col-sm-10">
					<select class="form-control" id="ijazah">
						<option value="">Pilih Ijazah Terakhir</option>
						<option value="SMA">SMA</option>
						<option value="MA">MA</option>
						<option value="SMK">SMK</option>
						<option value="S1">S1</option>
						<option value="S2">S2</option>
						<option value="S3">S3</option>
					</select>
				</div>
			</div>
			<span id="notifij" style="color:red;display:none;">Pendidikan Terakhir Belum Dipilih</span>
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Kampus / Lembaga</label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="Nama Kampus/Lembaga Terakhir" id="kampus" autocomplete="off">
				</div>
			</div>
			<span id="notifkm" style="color:red;display:none;">Nama Kampus/Lembaga Belum Diisi</span>
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">username</label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="Username" id="username" autocomplete="off">
				</div>
			</div>
			<span id="notifus" style="color:red;display:none;">Username Belum Diisi</span>
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Password</label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="Password" id="password" autocomplete="off">
				</div>
			</div>
			<span id="notifps" style="color:red;display:none;">Password Belum Diisi</span>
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
		  <h4 class="modal-title">Import Data Guru</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">
			<form id="form-data">
			  <div class="input-group">						
				<span class="input-group-addon"><i class="fa fa-file-excel-o"></i></span>
				<input type="file" class="form-control" id="excel" name="excel">
			  </div>
			  <span id="notifex" style="color:red"></span>
			</form>
			</br>
			<a href="#" onclick="DownloadFile('Template_Guru_1.0.csv')" class="btn btn-secondary">Download Template</a></br>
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
  
  <div class="modal fade" id="copy" role="dialog">
	<div class="modal-dialog">
	  <div class="modal-content">
		<div class="modal-header">
		  <h4 class="modal-title">Copy Data Guru</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">
			<textarea class="form-control" id="text" rows="6"></textarea>
		</div>
		<div class="modal-footer">		  
		  <span id="tercopy" style="display:none; color:blue;">Sudah di copy</span>
		  <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
		  <button type="submit" class="btn btn-primary" onclick="copyTeks()">Copy</button>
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
		  <h4 class="modal-title">Edit Data Guru</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">
			<div class="dataguru"></div>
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
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script type="text/javascript">
$("#pesan").fadeOut(5000);
$("#simpan").click(function(){
	var kode = $("#kode").val();
	var nama = $("#nama").val();
	var jk = $("#jk").val();
	var tempat = $("#tempat").val();
	var tanggal = $("#tanggal").val();
	var alamat = $("#alamat").val();
	var ijazah = $("#ijazah").val();
	var kampus = $("#kampus").val();
	var user = $("#username").val();
	var pass = $("#password").val();
if(kode.length==""){
    $("#notifkd").show();
    $("#notifkd").fadeOut(3000);
}else if(nama.length==""){
    $("#notifnm").show();
    $("#notifnm").fadeOut(3000);
}else if(jk.length==""){
    $("#notifjk").show();
    $("#notifjk").fadeOut(3000);
}else if(tempat.length==""){
    $("#notiftm").show();
    $("#notiftm").fadeOut(3000);
}else if(tanggal.length==""){
    $("#notiftg").show();
    $("#notiftg").fadeOut(3000);
}else if(alamat.length==""){
    $("#notifal").show();
    $("#notifal").fadeOut(3000);
}else if(ijazah.length==""){
    $("#notifij").show();
    $("#notifij").fadeOut(3000);
}else if(kampus.length==""){
    $("#notifkm").show();
    $("#notifkm").fadeOut(3000);
}else if(user.length==""){
    $("#notifus").show();
    $("#notifus").fadeOut(3000);
}else if(pass.length==""){
    $("#notifps").show();
    $("#notifps").fadeOut(3000);
}else{
	$("#simpan").prop("disabled",true);
	$("#animasi").show();
	$.ajax({
		url : "gurucrud.php",
		method : "POST",
		data : {
			"kode":kode,
			"nama":nama,
			"jk":jk,
			"tempat":tempat,
			"tanggal":tanggal,
			"alamat":alamat,
			"ijazah":ijazah,
			"kampus":kampus,
			"user":user,
			"pass":pass,
			"status":"simpan"
		},
		success: function(data){
			window.location = "guru.php"		
		}
	});
}
})
$('#edit').on('show.bs.modal', function (e) {
var rowid = $(e.relatedTarget).data('id');
	$.ajax({
		url : "guruedit.php",
		method : "POST",
		data : {"id":rowid},
		success: function(data){
			$(".dataguru").html(data);		
		}
	})
})
$('#hapus').on('show.bs.modal', function (e) {
var rowid = $(e.relatedTarget).data('id');
	$.ajax({
		url : "guruhapus.php",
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
		url : "gurucrud.php",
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
if(excel.length==""){
	$("#notifex").html("File CSV Belum Ada");
}else{
	$("#proses").prop("disabled",true);	
	$("#animasixy").show();
	let formData = new FormData();
	formData.append('excel', nama);
	formData.append('status', "import");
	$.ajax({
	  url: "gurucrud.php",
	  type: "POST",
	  data: formData,
	  cache: false,
	  processData: false,
	  contentType: false,
	  success:function(response){
		window.location = "guru.php"
	  },
	})
}
})
$(".copy").click(function() {
$("#tercopy").hide();
var rowid = $(this).data('id');
var tmp = rowid.split("#");
var ok = "Nama : "+tmp[0]+"\nUsername : "+tmp[1]+"\nPassword : "+tmp[2]+"\nLink Aplikasi : "+tmp[3];
	$("#copy").modal("show");
	$('#text').val(ok);		
})
function copyTeks(){
	var valueText = $("#text").select().val(); 
	document.execCommand("copy");
	$("#tercopy").show();
}
</script>
</body>
</html>

<?php
}else{
	header("location:index.php");
}
?>