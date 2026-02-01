<?php
session_start();
date_default_timezone_set("Asia/Jakarta");
include_once('proses/abs_gurutm.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$kelas = $_SESSION['skelas'];
$mapel = $_SESSION['smapel'];
$semester = $_SESSION['idsms'];
$tapel = $_SESSION['idtapel'];
$tgl = date("Y-m-d");
$hr = date("w");
$hari = $hr+1;	
$jam = $koneksi->jam($kelas, $mapel, $hari);
$murid = $koneksi->murid($kelas);

foreach($jam as $jam){
//$jm = substr($jam['nama_jam'],7,3);
?>	
<input type="hidden" class="jamx" value="<?php echo "$jam[id_jam]"; ?>">
<?php } ?>
<input type="hidden" id="kelas" value="<?php echo "$kelas"; ?>">
<input type="hidden" id="mapel" value="<?php echo "$mapel"; ?>">
	<table class="table table-bordered table-striped" id="tampil">
	  <thead>
		<tr>
			<th class="headertbl" scope="col">Nama</th>
			<th class="headertbl" scope="col">M</th>
			<th class="headertbl" scope="col">S</th>
			<th class="headertbl" scope="col">I</th>
			<th class="headertbl" scope="col">D</th>
			<th class="headertbl" scope="col">A</th>
		</tr>
	  </thead>
	  <tbody>
		<?php		
		foreach($murid as $row){						
		$cek = $koneksi->ck($mapel, $row['id_murid'], $tgl);
		$ck = isset($cek['ck']) ? ($cek['ck']) : '';
		$izinx = $koneksi->izin($row['id_murid'], $tgl);
			if (is_array($izinx) || is_object($izinx))
			{
		?>
		<tr>
		  <td><?php echo "$row[nama_murid]"; ?></td>                                      
		  <td colspan="5"><input type="radio" name="perizinan<?php echo "$row[id_murid]";?>" data-id="<?php echo "$row[id_murid]#$izinx[statusx]";?>" class="perizinan" <?php if($ck!=""){ echo"checked"; } ?>><?php echo"Tidak Masuk($izinx[statusx]) Karena : $izinx[keterangan]"; ?></td>		  
		</tr>
		<?php
			}else{
		?>
		<tr>
		  <td><?php echo "$row[nama_murid]"; ?></td>                                      
		  <td><input type="radio" name="masuk<?php echo "$row[id_murid]";?>" data-id="<?php echo "$row[id_murid]";?>" class="masuk" <?php if($ck=='m'){ echo "checked"; } ?>></td>
		  <td><input type="radio" name="sakit<?php echo "$row[id_murid]";?>" data-id="<?php echo "$row[id_murid]";?>" class="sakit" <?php if($ck=='s'){ echo "checked"; } ?>></td>
		  <td><input type="radio" name="izin<?php echo "$row[id_murid]";?>" data-id="<?php echo "$row[id_murid]";?>" class="izin" <?php if($ck=='i'){ echo "checked"; } ?>></td>
		  <td><input type="radio" name="dispen<?php echo "$row[id_murid]";?>" data-id="<?php echo "$row[id_murid]";?>" class="dispen" <?php if($ck=='d'){ echo "checked"; } ?>></td>
		  <td><input type="radio" name="alpha<?php echo "$row[id_murid]";?>" data-id="<?php echo "$row[id_murid]";?>" class="alpha" <?php if($ck=='a'){ echo "checked"; } ?>></td>
		</tr>
		<?php
			}
		}
		?>
	</body>
	</table>
<script>
$(".masuk").click(function(){
   $("#animasix").show();
   var id = $(this).attr("data-id");
   var jam = [];
   var mpl = $("#mapel").val();
   var kls = $("#kelas").val();
   $(".jam").each(function(){
      jam.push(this.value);
   });

   $.ajax({
	  url: "abs_gurutmcrud.php", 
	  type: "POST",
	  data: {
			"rowid" : id,
			"jam" 	: jam,
			"kelas" : kls,
			"mapel" : mpl,
			"ket" 	: "m",
			"status" : "simpan",
		  }, 
	  success : function(data){
		  $("#animasix").hide();
			if(data==1){
				$('#tampil').load('absensilengkap.php');
			}else{
				$('#tampil').load('abs_gurutmmurid2.php');
			}			
		}
	});
});
$(".sakit").click(function(){
   $("#animasix").show();
   var id = $(this).attr("data-id");
   var jam = [];
   var mpl = $("#mapel").val();
   var kls = $("#kelas").val();
   $(".jam").each(function(){
      jam.push(this.value);
   });
   $.ajax({
	  url: "abs_gurutmcrud.php", 
	  type: "POST",
	  data: {
			"rowid" : id,
			"jam" 	: jam,
			"kelas" : kls,
			"mapel" : mpl,
			"ket" 	: "s",
			"status" : "simpan",
		  }, 
	  success : function(data){
			$("#animasix").hide();
			if(data==1){
				$('#tampil').load('absensilengkap.php');
			}else{
				$('#tampil').load('abs_gurutmmurid2.php');
			}
		}
	});
});
$(".izin").click(function(){
   $("#animasix").show();
   var id = $(this).attr("data-id");
   var jam = [];
   var mpl = $("#mapel").val();
   var kls = $("#kelas").val();
   $(".jam").each(function(){
      jam.push(this.value);
   });
   $.ajax({
	  url: "abs_gurutmcrud.php", 
	  type: "POST",
	 data: {
			"rowid" : id,
			"jam" 	: jam,
			"kelas" : kls,
			"mapel" : mpl,
			"ket" 	: "i",
			"status" : "simpan",
		  }, 
	  success : function(data){
			$("#animasix").hide();
			if(data==1){
				$('#tampil').load('absensilengkap.php');
			}else{
				$('#tampil').load('abs_gurutmmurid2.php');
			}
		}
	});
});
$(".dispen").click(function(){
   $("#animasix").show();
   var id = $(this).attr("data-id");
   var jam = [];
   var mpl = $("#mapel").val();
   var kls = $("#kelas").val();
   $(".jam").each(function(){
      jam.push(this.value);
   });
   $.ajax({
	  url: "abs_gurutmcrud.php", 
	  type: "POST",
	 data: {
			"rowid" : id,
			"jam" 	: jam,
			"kelas" : kls,
			"mapel" : mpl,
			"ket" 	: "d",
			"status" : "simpan",
		  }, 
	  success : function(data){
			$("#animasix").hide();
			if(data==1){
				$('#tampil').load('absensilengkap.php');
			}else{
				$('#tampil').load('abs_gurutmmurid2.php');
			}
		}
	});
});
$(".alpha").click(function(){
   $("#animasix").show();
   var id = $(this).attr("data-id");
   var jam = [];
   var mpl = $("#mapel").val();
   var kls = $("#kelas").val();
   $(".jam").each(function(){
      jam.push(this.value);
   });
   $.ajax({
	  url: "abs_gurutmcrud.php", 
	  type: "POST",
	  data: {
			"rowid" : id,
			"jam" 	: jam,
			"kelas" : kls,
			"mapel" : mpl,
			"ket" 	: "a",
			"status" : "simpan",
		  }, 
	  success : function(data){
			$("#animasix").hide();
			if(data==1){
				$('#tampil').load('absensilengkap.php');
			}else{
				$('#tampil').load('abs_gurutmmurid2.php');
			}
		}
	});
});
$(".perizinan").click(function(){
   $("#animasix").show();
   var id = $(this).attr("data-id");
   var tmp = id.split("#");
   var jam = [];
   var mpl = $("#mapel").val();
   var kls = $("#kelas").val();
   $(".jam").each(function(){
      jam.push(this.value);
   });   
   $.ajax({
	  url: "absensicrud.php", 
	  type: "POST",
	  data: {
			"rowid" : tmp[0],
			"jam" 	: jam,
			"kelas" : kls,
			"mapel" : mpl,
			"ket" 	: tmp[1],
			"status" : "simpan",
		  }, 
	  success : function(data){
			$("#animasix").hide();
			if(data==1){
				$('#tampil').load('absensilengkap.php');
			}else{
				$('#tampil').load('abs_gurutmmurid2.php');
			}
		}
	});
});
</script>	
<?php
}else{
	header("locations:../index.php");
}
?>