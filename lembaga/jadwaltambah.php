<?php
session_start();
include_once('proses/jadwal.php');
//buat objek dari class database(instansiasi/buat objek)
$koneksi = new database();
if(isset($_SESSION['is_login']))
{
$hari = $koneksi->tambahhari($_POST['rowid']);
$kelas = $koneksi->tambahkelas($_SESSION['idlem']);
$mapel = $koneksi->jadwalmapel($_SESSION['idlem']);
$guru = $koneksi->jadwalguru($_SESSION['idlem']);
echo "<h5>Hari $hari[nama_hari]</h5>";
?>
</br>
<div class="row">
<input type="hidden" id="idhari" value="<?php echo "$_POST[rowid]"; ?>">
<input type="hidden" id="idguru" value="<?php echo "$_SESSION[idguru]"; ?>">
<section class="col-lg-6">
	<div class="mb-3 row">
		<div class="col-sm-12">
		<select class="form-control kelasy">
			<option value="">Pilih Kelas</option>					
		<?php
			foreach($kelas as $kls){
				echo "<option value='$kls[id_kelas]#$kls[id_jurusan]'>$kls[nama_kelas]</option>";
			}
		?>
		</select>		
		</div>
	</div>
<span id="notifklsx" style="color:red;display:none;">Data Kelas Kosong</span>	
</section>
<section class="col-lg-6">
	<div class="mb-3 row">
		<div class="col-sm-12">			
			<div id="jamku">
				<select class="form-control jamx">
					<option value="">Pilih Jam</option>	
				</select>
			</div>
		</div>
	</div>
</section>
<section class="col-lg-6">
	<div class="mb-3 row">
		<div class="col-sm-12">
		<select class="form-control mapelx" id="mapelxyz">
			<option value="">Pilih Mapel</option>					
		<?php
			foreach($mapel as $mpl){
				echo "<option value='$mpl[id_mapel]'>$mpl[nama_mapel]</option>";
			}
		?>
		</select>		
		</div>
	</div>
<span id="notifmply" style="color:red;display:none;">Data Mapel Kosong</span>	
</section>
<section class="col-lg-6">
	<div class="mb-3 row">
		<div class="col-sm-12">
		<select class="form-control gurux" id="guruxyz">
			<option value="">Pilih Guru</option>					
		<?php
			foreach($guru as $gr){
				echo "<option value='$gr[id_guru]'>$gr[nama_guru]</option>";
			}
		?>
		</select>		
		</div>
	</div>
<span id="notifgry" style="color:red;display:none;">Data Guru Kosong</span>
</section>
</div>
<div class="modal-footer">
	<span id="animasiy" style="display:none;"><img src="animasi.gif" width="50px"/></span>				  
	<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
	<button type="submit" id="simpanlagi" class="btn btn-primary">Simpan</button>
</div>
<script type="text/javascript">
$("#mapelxyz").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Mapel"
});
$("#guruxyz").select2({
	theme: "classic",
	width: "100%",
	placeholder: "Pilih Nama Guru"
});
$("#simpanlagi").prop("disabled",true);
$(".kelasy").change(function() {
	var hari = $("#idhari").val();
	var kelas = $(".kelasy").val();
if(kelas.length!=""){
	$("#simpanlagi").prop("disabled",true);
	$.ajax({
	  url: "jadwaltambahgetjam.php",
	  type: "POST",
	  data: {
		  "hari": hari,			 
		  "kelas": kelas			 
	  },
	  success:function(data){
		$("#jamku").html(data);
	  }
	})
}else{
	$("#jamxy").val("");
}
});
$('#simpanlagi').click(function() {
	var kelas = $(".kelasy").val();
	var tmp1 = kelas.split("#");
	var kelas = tmp1[0];
	var jurusan = tmp1[1];
	var hari = $("#idhari").val();	
	var jam = $("#jamxy").val();	
	var user = $("#idguru").val();
	var mapel = $(".mapelx").val();	
	var guru = $(".gurux").val();	
	if(kelas.length == "") {
		$("#notifklsx").show();
		$("#notifklsx").fadeOut(3000);
	}else if(mapel.length == "") {
		$("#notifmply").show();
		$("#notifmply").fadeOut(3000);
	}else if(guru.length == ""){
		$("#notifgry").show();
		$("#notifgry").fadeOut(3000);
	}else{
	$("#simpanlagi").prop("disabled",true);
	$("#animasiy").show();
	$.ajax({
	  url: "jadwalcrud.php",
	  type: "POST",
	  data: {
		  "hari": hari,		  		  
		  "kelas": kelas,		  		  
		  "jurusan": jurusan,		  		  
		  "jam": jam, 		  		  
		  "user": user,			  		
		  "mapel": mapel,		  		
		  "guru": guru,		  		
		  "status": "simpanlagi"		 
		},
		  success:function(data){			
			window.location.href = "jadwal.php";			
			},
		})
	}
});
</script>
<?php
}else{
	header("location:../index.php");
}	
?>
