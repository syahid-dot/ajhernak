<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Ajhernak</title>
<style>
html,* { margin:0; padding:0}
body { width:100%; height:100%;}
.demo { margin:0 auto; width:100%; height:100%;}
h1 { margin:150px auto 30px auto; text-align:center; font-family:'Roboto';}
</style>
</head>

<body>
<span id="waktu"></span>
<h1 style="color:green">Terima Kasih..!</br>Absensi Sudah Lengkap...</h1>
</div>
<script>
var waktu = 2;
setInterval(function() {
waktu--;
	if(waktu < 0) {
		window.location = 'abs_kegiatan.php';
	}else if(waktu == 2){
	}
	else{
		document.getElementById("waktu").innerHTML = waktu;
	}
}, 1000);
</script>

</body>
</html>
