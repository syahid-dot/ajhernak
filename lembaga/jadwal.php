
<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/jadwal.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$batas = 1;
$halaman = isset($_GET['halaman'])?(int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman>1) ? ($halaman * $batas) - $batas : 0;	
$previous = $halaman - 1;
$next = $halaman + 1;

$data = $koneksi->paging($_SESSION['idlem']);
$jumlah_data = $data['jml'];
$total_halaman = ceil($jumlah_data / $batas);

$jurusan = $koneksi->jurusan($_SESSION['idlem'], $halaman_awal, $batas);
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
              <li class="breadcrumb-item active">Data Jadwal</li>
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
		    echo"$_SESSION[tapel]|$_SESSION[sms]";
			if(@$_SESSION['notif']!=""){
				echo "<span id='pesan'>$_SESSION[notif]</span>";
			}
			$_SESSION['notif']="";		
		?>
			  <div class="row">
		<?php		
		if (is_array($jurusan) || is_object($jurusan))
		{
			foreach($jurusan as $jrs){						
			$hari = $koneksi->jadwalhari($jrs['id_jurusan']);
			if (is_array($hari) || is_object($hari))
			{
				foreach($hari as $hr){
					$jml = $koneksi->jadwaljml($jrs['id_jurusan'], $hr['id_hari']);
		?>
				<section class="col-lg-12">
		<?php
		echo "<p>$jrs[nama_jurusan]</p>";
		?>
				<table class="table table-bordered">
						<tr>
						  <th>JAM</th>	
						  <th colspan="<?php echo "$jml[jml]"; ?>">
							<center>
								<?php echo "$hr[nama_hari]"; ?>
								<a href="#" data-toggle="modal" data-target="#tambahlagi" data-id="<?php echo "$hr[id_hari]";?>"><i class="fas fa-plus-circle"></i>Tambah</a>
							</center>
						  </th>
						</tr>
						<tr>
						  <th>KE</th>
					<?php
					$no=0;
					$kelas = $koneksi->kelas($jrs['id_jurusan'], $hr['id_hari']);
					if (is_array($kelas) || is_object($kelas))
					{
						foreach($kelas as $kls){
							echo "<th>$kls[nama_kelas]</th>";
							$tampung[$no] = $kls['id_kelas'];
						$no++;
						}
					}
					?>
						</tr>
					<?php
					$no=1;
					$jam = $koneksi->jam($jrs['id_jurusan'], $hr['id_hari']);
					if (is_array($jam) || is_object($jam))
					{
					foreach($jam as $jm){										
					?>
						<tr>
							<td><?php echo "$jm[nama_jam]"; ?></td>
					<?php
					for($i=0; $i<$jml['jml']; $i++)
					{
						$tampil = $koneksi->tampil($tampung[$i], $hr['id_hari'], $jm['id_jam']);
						$id = isset($tampil['id_jadwal']) ? ($tampil['id_jadwal']) : '';			
					?>
							<td><?php if($id==""){ echo ""; }else{?>
								<a href="#lihat" data-toggle="modal" style="color:blue;" data-id="<?php echo "$id";?>" title="lihat"><?php echo "$tampil[id_guru]#$tampil[id_mapel]"; ?></a>
							<?php } ?></td>
					<?php
					}
					?>						
						</tr>
					<?php
						$no++;
						}
					}
					?>							
					</table>
				</section>				
			<?php
						}
					}
				}
			}
			?>
              </div>
			  <div id="paging">
				<nav class="text-right">
					<ul class="pagination justify-content-center">
						<li class="page-item">
							<a class="page-link" <?php if($halaman > 1){ echo "href='?halaman=$previous'"; } ?>>&laquo;Mundur</a>
						</li>
						<?php 
						for($x=1;$x<=$total_halaman;$x++){
						?> 
							<li class="page-item <?php if($halaman==$x){ echo "active"; }?>"><a class="page-link" href="?halaman=<?php echo $x ?>"><?php echo $x; ?></a></li>
							<?php
						}
						?>				
						<li class="page-item">
							<a  class="page-link" <?php if($halaman < $total_halaman) { echo "href='?halaman=$next'"; } ?>>Maju&raquo;</a>
						</li>
					</ul>
				</nav>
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
		  <h4 class="modal-title">Form Input Jadwal</h4>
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
					$hari = $koneksi->hari();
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
					<input type="hidden" id="user" value="<?php echo "$_SESSION[idguru]"; ?>">			
					<input type="hidden" id="lembaga" value="<?php echo "$_SESSION[idlem]"; ?>">
				<div id="datakelas">
					<select class="form-control" id="kelas">
						<option value="">Pilih Kelas</option>					
					</select>
				</div>
				</div>
				<label class="col-sm-3 btn btn-default"><a href="#" id="proses">PROSES</a></label>
			<span id="notifkls" style="color:red;display:none;">Kelas Belum Dipilih</span>
			</div>
			</section>			
        </div>		
		<div id="datajam" style="display:none;"></div>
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
	
	<div class="modal fade" id="tambahlagi" role="dialog">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content" style="border-top-color:#00c0ef; border-top-style:solid; border-width:5px;">
				<div class="modal-header">
					<h4 class="modal-title">Data Jadwal</h4>
					  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					  </button>
				</div>
				<div class="modal-body">
					<div class="tambah"></div>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="lihat" role="dialog">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content" style="border-top-color:#00c0ef; border-top-style:solid; border-width:5px;">
				<div class="modal-header">
					<h4 class="modal-title">Data Jadwal</h4>
					  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					  </button>
				</div>
				<div class="modal-body">
					<div class="lihat"></div>
				</div>
			</div>
		</div>
	</div>		
	
	<div class="modal fade" id="hapus" role="dialog">
		<div class="modal-dialog" role="document">
			<div class="modal-content" style="border-top-color:#00c0ef; border-top-style:solid; border-width:5px;">
				<div class="modal-header">
					<h4 class="modal-title">Hapus Jadwal</h4>
					  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					  </button>
				</div>
				<div class="modal-body">
					<div class="hapusjadwal"></div>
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
<!-- Select 2 -->
<script src="../plugins/js/select2.min.js"></script>
<script type="text/javascript">
$(document).ready(function(){
$("#pesan").fadeOut(3000);	
	$("#hari").change(function() {
		var hari = $("#hari").val();
		$("#simpan").prop("disabled",true);
		$.ajax({
		  url: "jadwalkelas.php",
		  type: "POST",
		  data: {
			  "hari": hari,			 
		  },
		  success:function(data){
			$("#datakelas").html(data);
		  }
		})
	});
	$("#proses").click(function(){
		var hari = $("#hari").val();
		var kls = $("#kelas").val();
		if(hari.length==""){
			$("#notifhr").show();
			$("#notifhr").fadeOut(3000);
		}else if(kls.length==""){
			$("#notifkls").show();
			$("#notifkls").fadeOut(3000);
		}else{
		$("#simpan").prop("disabled",false);
		$("#datajam").show();				
		$.ajax({
		  url: "jadwaljam.php",
		  type: "POST",
		  data: {
			  "hari": hari,			 
			  "kelas": kls		 
		  },
		  success:function(data){
			$("#datajam").html(data);
		  }
		});
		}
	})
});

$('#simpan').click(function() {
	var kelas = $("#kelas").val();
	var tmp1 = kelas.split("#");
	var kelas = tmp1[0];
	var jurusan = tmp1[1];	
	var hari = $("#hari").val();		
	var user = $("#user").val();
	var lembaga = $("#lembaga").val();
	var jam = [];
	var mapel = [];
	var guru = [];
	let cek;
	let ada;
    $('.jamx').each(function(){		
		jam.push($(this).val());	       
    });
	$('.mapel').each(function(){
		cek = $(this).val().length;
		if(cek>0){
			mapel.push($(this).val());		
		}else{		
			 ada = 1;
		}
    });
	$('.guru').each(function(){
       cek1 = $(this).val().length;
		if(cek1>0){
			guru.push($(this).val());		
		}else{		
			 ada = 1;
		}
    });	
	if(hari.length == "") {
		$("#notifhr").show();
		$("#notifhr").fadeOut(3000);
	}else if(kelas.length == ""){
		$("#notifkls").show();
		$("#notifkls").fadeOut(3000);
	}else if(ada == 1){
		$("#notifjam").show();
		$("#notifjam").fadeOut(3000);
	}else{
	$("#simpan").prop("disabled",true);
	$("#animasi").show();
	$.ajax({
	  url: "jadwalcrud.php",
	  type: "POST",
	  data: {
		  "hari": hari, 
		  "kelas": kelas, 
		  "jurusan": jurusan,		  
		  "user": user,		  
		  "lembaga": lembaga,
		  "jam": jam,		  		
		  "mapel": mapel,		  		
		  "guru": guru,		  		
		  "status": "simpan"		 
		},
		  success:function(data){			
			window.location.href = "jadwal.php";			
			},
		})
	}
});
$(document).ready(function(){
	$('#lihat').on('show.bs.modal', function (e) {
		var rowid = $(e.relatedTarget).data('id');
		//menggunakan fungsi ajax untuk pengambilan data
		$.ajax({
			type : 'post',
			url : 'jadwallihat.php',
			data :  'rowid='+ rowid,
			success : function(data){
			$('.lihat').html(data);//menampilkan data ke dalam modal
			}
		});
	 });
});
$(document).ready(function(){
	$('#tambahlagi').on('show.bs.modal', function (e) {
		var rowid = $(e.relatedTarget).data('id');
		//menggunakan fungsi ajax untuk pengambilan data
		$.ajax({
			type : 'post',
			url : 'jadwaltambah.php',
			data :  'rowid='+ rowid,
			success : function(data){
			$('.tambah').html(data);//menampilkan data ke dalam modal
			}
		});
	 });
});
$(document).ready(function(){
	$('#hapus').on('show.bs.modal', function (e) {
		var rowid = $(e.relatedTarget).data('id');
		//menggunakan fungsi ajax untuk pengambilan data
		$.ajax({
			type : 'post',
			url : 'jadwalhapus.php',
			data :  'rowid='+ rowid,
			success : function(data){
			$('.hapusjadwal').html(data);//menampilkan data ke dalam modal
			}
		});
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