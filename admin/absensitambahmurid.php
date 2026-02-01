<?php
include_once('proses/absensi.php');
$koneksi = new database();
if(isset($_SESSION['admin']))
{
$_SESSION['ket'] = $ket;
$_SESSION['alasan'] = $alasan;
$jam = $koneksi->jam($_SESSION['hari'], $_SESSION['mapel'], $_SESSION['kelas']);
if (is_array($jam) || is_object($jam))
{
	foreach($jam as $jm){		
		echo "<input type='hidden' class='jam' value='$jm[id_jam]'>";
	}
}
?>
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
	$murid = $koneksi->murid($_SESSION['kelas']);
	foreach($murid as $row){						
	$cek = $koneksi->ck($_SESSION['mapel'], $row['id_murid'], $_SESSION['tanggal']);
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
**Pastikan Muncul Notifikasi Sudah Absen **
</br>
</br>
</br>
<script>
$(".masuk").click(function(){
	$("#animasix").show();
	var id = $(this).attr("data-id");
	var jam = [];   
	$(".jam").each(function(){
      jam.push(this.value);
	});
   $.ajax({
	  url: "absensicrud.php", 
	  type: "POST",
	  data: {
			"rowid" : id,
			"jam" 	: jam,
			"ck" 	: "m",
			"status" : "simpan",
		  }, 
	  success : function(data){
		  $("#animasix").hide();
			if(data==1){
				$('#tampil').load('lengkap.php');
			}else{
				$('#tampil').load('absensitambahmurid2.php');
			}			
		}
	});
});
$(".sakit").click(function(){
	$("#animasix").show();	
	var id = $(this).attr("data-id");
	var jam = [];   
	$(".jam").each(function(){
      jam.push(this.value);
	});
   $.ajax({
	  url: "absensicrud.php", 
	  type: "POST",
	  data: {
			"rowid" : id,
			"jam" 	: jam,
			"ck" 	: "s",
			"status" : "simpan",
		  }, 
	  success : function(data){
		  $("#animasix").hide();
			if(data==1){
				$('#tampil').load('lengkap.php');
			}else{
				$('#tampil').load('absensitambahmurid2.php');
			}			
		}
	});
});
$(".izin").click(function(){
	$("#animasix").show();
	var id = $(this).attr("data-id");
	var jam = [];   
	$(".jam").each(function(){
      jam.push(this.value);
	});
   $.ajax({
	  url: "absensicrud.php", 
	  type: "POST",
	  data: {
			"rowid" : id,
			"jam" 	: jam,
			"ck" 	: "i",
			"status" : "simpan",
		  }, 
	  success : function(data){
		  $("#animasix").hide();
			if(data==1){
				$('#tampil').load('lengkap.php');
			}else{
				$('#tampil').load('absensitambahmurid2.php');
			}			
		}
	});
});
$(".alpha").click(function(){
	$("#animasix").show();	
	var id = $(this).attr("data-id");
	var jam = [];   
	$(".jam").each(function(){
      jam.push(this.value);
	});
   $.ajax({
	  url: "absensicrud.php", 
	  type: "POST",
	  data: {
			"rowid" : id,
			"jam" 	: jam,			
			"ck" 	: "a",
			"status" : "simpan",
		  }, 
	  success : function(data){
		  $("#animasix").hide();
			if(data==1){
				$('#tampil').load('lengkap.php');
			}else{
				$('#tampil').load('absensitambahmurid2.php');
			}			
		}
	});
});
</script>
<?php
}else{
	header("location:index.php");
}
?>