<?php
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/abs_kegiatan.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$kelas = $_SESSION['skelas'];
$kegiatan = $_SESSION['skegiatan'];
$tgl = date("Y-m-d");
$murid = $koneksi->murid($kegiatan, $kelas);
?>
<input type="hidden" id="kelas" value="<?php echo "$kelas"; ?>">
<input type="hidden" id="kegiatan" value="<?php echo "$kegiatan"; ?>">
	<table class="table table-bordered table-striped" id="tampil">
	  <thead>
		<tr>
			<th class="headertbl" scope="col">Nama</th>
			<th class="headertbl" scope="col">M</th>
			<th class="headertbl" scope="col">S</th>
			<th class="headertbl" scope="col">I</th>
			<th class="headertbl" scope="col">A</th>
		</tr>
	  </thead>
	  <tbody>
		<?php		
		foreach($murid as $row){						
		$cek = $koneksi->ck($kegiatan, $row['id_murid'], $tgl);
		$m = isset($cek['ck']) ? ($cek['ck']) : '';
		$s = isset($cek['ck']) ? ($cek['ck']) : '';
		$i = isset($cek['ck']) ? ($cek['ck']) : '';
		$a = isset($cek['ck']) ? ($cek['ck']) : '';
		?>
		<tr>
		  <td><?php echo "$row[nama_murid]"; ?></td>                                      
		  <td><input type="radio" name="masuk<?php echo "$row[id_murid]";?>" data-id="<?php echo "$row[id_murid]";?>" class="masuk" <?php if($m=='m'){ echo "checked"; } ?>></td>
		  <td><input type="radio" name="sakit<?php echo "$row[id_murid]";?>" data-id="<?php echo "$row[id_murid]";?>" class="sakit" <?php if($s=='s'){ echo "checked"; } ?>></td>
		  <td><input type="radio" name="izin<?php echo "$row[id_murid]";?>" data-id="<?php echo "$row[id_murid]";?>" class="izin" <?php if($i=='i'){ echo "checked"; } ?>></td>
		  <td><input type="radio" name="alpha<?php echo "$row[id_murid]";?>" data-id="<?php echo "$row[id_murid]";?>" class="alpha" <?php if($a=='a'){ echo "checked"; } ?>></td>
		</tr>
		<?php
		 }
		?>
	</body>
	</table>
	
<script>
$(".masuk").click(function(){
   $("#animasix").show();
   var id = $(this).attr("data-id");
   var kgt = $("#kegiatan").val();
   var kls = $("#kelas").val();   
   $.ajax({
	  url: "abs_kegiatancrud.php", 
	  type: "POST",
	  data: {
			"rowid" : id,
			"kelas" : kls,
			"kegiatan" : kgt,
			"ket" 	: "m",
			"status" : "simpan",
		  }, 
	  success : function(data){
		  $("#animasix").hide();
			if(data==1){
				$('#tampil').load('abs_kegiatanlengkap.php');
			}else{
				$('#tampil').load('abs_kegiatanmurid2.php');
			}			
		}
	});
});
$(".sakit").click(function(){
   $("#animasix").show();
   var id = $(this).attr("data-id");
   var kgt = $("#kegiatan").val();
   var kls = $("#kelas").val();
   $.ajax({
	  url: "abs_kegiatancrud.php", 
	  type: "POST",
	  data: {
			"rowid" : id,
			"kelas" : kls,
			"kegiatan" : kgt,
			"ket" 	: "s",
			"status" : "simpan",
		  }, 
	  success : function(data){
			$("#animasix").hide();
			if(data==1){
				$('#tampil').load('abs_kegiatanlengkap.php');
			}else{
				$('#tampil').load('abs_kegiatanmurid2.php');
			}
		}
	});
});
$(".izin").click(function(){
   $("#animasix").show();
   var id = $(this).attr("data-id");
   var kgt = $("#kegiatan").val();
   var kls = $("#kelas").val();
   $.ajax({
	  url: "abs_kegiatancrud.php", 
	  type: "POST",
	 data: {
			"rowid" : id,
			"kelas" : kls,
			"kegiatan" : kgt,
			"ket" 	: "i",
			"status" : "simpan",
		  }, 
	  success : function(data){
			$("#animasix").hide();
			if(data==1){
				$('#tampil').load('abs_kegiatanlengkap.php');
			}else{
				$('#tampil').load('abs_kegiatanmurid2.php');
			}
		}
	});
});
$(".alpha").click(function(){
   $("#animasix").show();
   var id = $(this).attr("data-id");
   var kgt = $("#kegiatan").val();
   var kls = $("#kelas").val();   
   $.ajax({
	  url: "abs_kegiatancrud.php", 
	  type: "POST",
	  data: {
			"rowid" : id,
			"kelas" : kls,
			"kegiatan" : kgt,
			"ket" 	: "a",
			"status" : "simpan",
		  }, 
	  success : function(data){
			$("#animasix").hide();
			if(data==1){
				$('#tampil').load('abs_kegiatanlengkap.php');
			}else{
				$('#tampil').load('abs_kegiatanmurid2.php');
			}
		}
	});
});
</script>
<?php
}else{
	header("location:../index.php");
}
?>