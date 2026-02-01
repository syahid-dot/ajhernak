<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/ra_mingguan.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$akhir = date('Y-m-d', strtotime("-1 day", strtotime(date("Y-m-d"))));							
$awal =  date('Y-m-d', time() - (60 * 60 * 24 * 7));
$batas = $koneksi->batas($_SESSION['idlem']);
$bj = isset($batas['jam']) ? ($batas['jam']) : '';	
$bh = isset($batas['hari']) ? ($batas['hari']) : '';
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
  <style type="text/css">

	/* activate the scrollbar on the table */
	#fixed-headers {
		border-collapse: collapse;
		width: 100%;
		height: 500px; 
		display: block; 
		overflow: auto; 
	}
	/* force the cells to be at the same size*/
	#fixed-headers td {
		padding: 0 1em !important; 
		border: 1px solid #eee  !important;
		border: 1px solid #000000  !important;
	}
	#fixed-headers thead {		
		transform: translateZ(0);
	}
	#fixed-headers thead th {
		border: 1px solid #000000  !important;
		text-align: center;
		background: #E0FFFF;
	}
	#fixed-headers tbody th {		
		color: blue;
		background: #FFE4E1;
		border: 1px solid #000000  !important;
		font-weight:normal;
		text-align: left;
		transform: translateZ(0);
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
        <!-- Main row -->
        <div class="row">
          <!-- Left col -->
          <section class="col-lg-12">
            <!-- Custom tabs (Charts with tabs)-->
            <div class="card">
              <div class="card-header">
                <h5 class="card-title">Rekap Mingguan(<?php echo "$awal - $akhir"; ?>)</h5>             
              </div><!-- /.card-header -->
			  <div class="card-body">
			  <h5>Atur Batas Maksimal Ketidakhadiran
			  <a href="#" class="atur" data-id="<?php echo "$bj#$bh"; ?>"><i class="fas fa-info-circle"></i>Klik</a></h5>
			<?php
			if(@$_SESSION['pesan']!=""){
				echo "<span id='pesan'>$_SESSION[pesan]</span>";
			}
			$_SESSION['pesan']="";
			?>
					<table id="fixed-headers">
					<thead>
						<tr>
							<th style="width:5%;" rowspan="2">#</th>
							<th style="width:25%;" rowspan="2">Murid</th>
							<th style="width:10%;" rowspan="2">Kelas</th>
							<th style="width:25%;" colspan="2">Jumlah Alpha</th>
							<th style="width:25%;" rowspan="2">Keterangan</th>							
							<th style="width:10%;" rowspan="2">Detail</th>
						</tr>
						<tr>
							<th>Jam</th>
							<th>Hari</th>
						</tr>
					</thead>
					<tbody>
					<?php
					$no=1;					
					$tampil = $koneksi->tampil($_SESSION['idlem'], $_SESSION['idguru'], $awal, $akhir);
					if (is_array($tampil) || is_object($tampil))
					{
					foreach($tampil as $row){
					$hari = $koneksi->hari($row['id_siswa'], $awal, $akhir);
					//$jam = $koneksi->jam($row['id_siswa'], $awal, $akhir);
					
					//$jamx = isset($jam['jml']) ? ($jam['jml']) : '';	
					$harix = isset($hari['jum']) ? ($hari['jum']) : '';						
					if($row['alpha']>=$bj){
					?>
						<tr>
							<td><?php echo "$no"; ?></td>							  
							<td><?php echo "$row[nama_murid]"; ?></td>							  
							<td><?php echo "$row[nama_kelas]"; ?></td>							  
							<td><?php echo "$row[alpha] TM"; ?></td>							  
							<td><?php echo "$harix TM"; ?></td>							  
							<td><?php echo "Tidak Masuk Melebihi Batas $bj Jam"; ?></td>						  
							<td><a href="ra_mingguanmurid.php?<?php echo "id=$row[id_siswa]&kls=$row[nama_kelas]";?>"><i class="fas fa-info-circle"></i>Klik</a></td>
						</tr>
					<?php
					$no++;
						}
					else if($harix>=$bh){
					?>
						<tr>
							<td><?php echo "$no"; ?></td>							  
							<td><?php echo "$row[nama_murid]"; ?></td>							  
							<td><?php echo "$row[nama_kelas]"; ?></td>							  
							<td><?php echo "$row[alpha] TM"; ?></td>							  
							<td><?php echo "$harix TM"; ?></td>							  
							<td><?php echo "Tidak Masuk Melebihi Batas $bh Hari"; ?></td>							  
							<td><a href="ra_mingguanmurid.php?<?php echo "id=$row[id_siswa]&kls=$row[nama_kelas]";?>"><i class="fas fa-info-circle"></i>Klik</a></td>														  
						</tr>
					<?php
					$no++;
					}else{
						
						}
					  }
					}
					?>
					</tbody>
					</table>
              </div><!-- /.card-body -->
              </div><!-- /.card -->
            </div><!-- /.row -->                              
          </section>
          <!-- /.Left col -->

        </div>
        <!-- /.row (main row) -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  
  <div class="modal fade" id="atur">
	<div class="modal-dialog">
	  <div class="modal-content">
		<div class="modal-header">
		  <h4 class="modal-title">Batas Maksimal</h4>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		  </button>
		</div>
		<div class="modal-body">
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Batas Jam</label>
				<div class="col-sm-10">
					<input type="number" id="bj" class="form-control" placeholder="Batas Jam">
				</div>
			</div>
			<div class="mb-3 row">
				<label class="col-sm-2 col-form-label">Batas Hari</label>
				<div class="col-sm-10">
					<input type="number" id="bh" class="form-control" placeholder="Batas Hari">
				</div>
			</div>							
		</div>
		<span id="notifatur" style="color:red;display:none;">Batas Jam Dan Bata Hari Tidak Boleh Kosong</span>
		<div class="modal-footer">
		  <span id="animasiy" style="display:none;"><img src="animasi.gif" width="50px"/></span>
		  <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
		  <button type="submit" class="btn btn-primary" id="aturx">Ubah</button>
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
$(document).ready(function(){
  $('#fixed-headers').scroll(function(ev) {
    /**
     * when the table scrolls, change header and row positions
     */
    $('thead th').css('transform', 'translateY(' + this.scrollTop + 'px)');
    $('tbody th').css('transform', 'translateX(' + this.scrollLeft + 'px)');
  });
});
$(".atur").click(function() {
var rowid = $(this).data('id');
var tmp = rowid.split("#");
	$("#atur").modal("show");
	$('#bj').val(tmp[0]);		
	$('#bh').val(tmp[1]);		
})
$("#aturx").click(function() {
var bj = $("#bj").val();
var bh = $("#bh").val();
if((bj.length=="") || (bj==0)){
    $("#notifatur").show();
    $("#notifatur").fadeOut(3000);
}
else if((bh.length=="") || (bh==0)){
    $("#notifatur").show();
    $("#notifatur").fadeOut(3000);
}else{
	$("#aturx").prop("disabled",true);
	$("#animasiy").show();
		$.ajax({
			url : "ra_mingguancrud.php",
			method : "POST",
			data : {"bj":bj, "bh":bh},
			success: function(data){
				window.location = "ra_mingguan.php"			
			}
		});
	}
})
</script>
</body>
</html>

<?php
}else{
	header("location:../index.php");
}
?>