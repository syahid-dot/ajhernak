<?php 
session_start();
include_once('proses/absensi.php');
$user = new database();
if(isset($_SESSION['admin']))
{
$tgl = date("Y-m-d");
$jml = $user->jamjumedit($_GET['kls'], $_GET['mpl'], $_GET['tgl']);
$jmlx = $user->jamedit($_GET['kls'], $_GET['mpl'], $_GET['tgl']);
$siswa = $user->siswaedit($_GET['kls'], $_GET['mpl'], $_GET['tgl']);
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
<style type="text/css">
@media only screen and (min-width: 300px) {
#animasi{
	z-index:10;
	top:100px;
	left:100px;
	}
#animasix{
	z-index:100;
	top:250px;
	left:100px;
	}	
}
@media only screen and (min-width: 600px) {
#animasix{
	z-index:100;
	top:250px;
	left:500px;
	}
#animasi{
	z-index:10;
	top:90px;
	left:500px;
	}
}	
}
/*refresh*/
.refresh{
	padding-left:10px;
}
/**select mapel kelas*/
select{
	border-radius : 5px;
	background-color: white;
	box-shadow: 1px 1px 2px #00FFFF;
}
#mapel{
	width:50%;
	height:30%;
}
#kelas{
	width:30%;
	height:30%;
}
/*absensi tabel*/
input[type=radio] {
    border: 0px;
    width: 25px;
    height: 2em;
}
input[type="radio"] {
	-ms-transform: scale(1.5); /* IE 9 */
	/*-webkit-transform: scale(1.5);*/ /* Chrome, Safari, Opera */
	/*transform: scale(1.5);*/
}
.headertbl {
	position: sticky;
	top:0;
	background-color:#E0FFFF;
	word-wrap: break-word;
}
.bungkustbl {
	z-index:10;
	padding-left:0px;
	width: 100%;
	height: 300px;
	overflow: auto;
}
thead{
	position: sticky;
	top: 0
}
</style>  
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
                <h3 class="card-title">                  
                  Edit Absensi
                </h3> 
              </div><!-- /.card-header -->
              <div class="card-body">
				<span id="pesan" style="color:green;"><?php if(@$_SESSION['notif']!=""){ echo "$_SESSION[notif]"; $_SESSION['notif']=""; } ?></span>				
					<table class="table table-borderless" id="tampil">
					  <thead>
						<tr>
							<th class="headertbl" scope="col" rowspan="2">Nama</th>
							<th class="headertbl" scope="col" colspan="<?php echo "$jml[jml]"; ?>">Jam Ke</th>
							<th class="headertbl" scope="col" rowspan="2">Edit</th>
							<th class="headertbl" scope="col" rowspan="2">Hapus</th>
						</tr>
						<tr>
						<?php
						foreach($jmlx as $row){
							$jm = $row['nama_jam'];
							$jm = substr($jm,7,3);
						?>
							<th class="headertbl" scope="col"><?php echo "$jm"; ?></th>
						<?php
						}
						?>
						</tr>
					  </thead>
					  <tbody>
						<?php		
						foreach($siswa as $row){						
						?>
						<tr>
						  <td><?php echo "$row[nama_murid]"; ?></td>                                      
						<?php		
						foreach($jmlx as $jamku){
							$cek = $user->jamckedit($row['id_murid'], $jamku['jamke'], $_GET['mpl'], $_GET['kls'], $_GET['tgl']);
							$ck = isset($cek['ck']) ? ($cek['ck']) : '';
						?>
							<td><?php echo "$ck"; ?></td>
						<?php
						}
						?>
							<td><a href="#" class="edit" data-id="<?php echo "$cek[id_absen_mapel]";?>" title="edit"><i class="fa fa-edit"></i></a></td>
							<td><a href="#" class="hapus" data-id="<?php echo "$cek[id_absen_mapel]";?>" title="hapus"><i class="fa fa-trash"></i></a></td>
						</tr>
						<?php
						 }
						?>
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
  
  <div class="modal fade" id="edit">
	<div class="modal-dialog">
	  <div class="modal-content">
		<div class="modal-header">
		  <h4 class="modal-title">Edit Data Absensi</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">
			<div class="editabsen"></div>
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
		  <h4 class="modal-title">Hapus Data Absensi</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">
			<div class="hapusabsen"></div>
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
$("#pesan").fadeOut(5000);
$(document).ready(function() {
	$('.edit').click(function () {
		var rowid = $(this).data('id');
		$("#edit").modal("show");
		//menggunakan fungsi ajax untuk pengambilan data	
		$.ajax({
			type : 'post',
			url : 'absensiedit.php',
			data :  'rowid='+ rowid,
			success : function(data){
			$('.editabsen').html(data);//menampilkan data ke dalam modal
			}
		});
	 });
})
$(document).ready(function() {
	$('.hapus').click(function () {
		var rowid = $(this).data('id');
		$("#hapus").modal("show");
		//menggunakan fungsi ajax untuk pengambilan data	
		$.ajax({
			type : 'post',
			url : 'absensihapus.php',
			data :  'rowid='+ rowid,
			success : function(data){
			$('.hapusabsen').html(data);//menampilkan data ke dalam modal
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