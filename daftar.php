<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Pendidikan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <h3 class="text-center mb-4">Daftar Akun Baru</h3>

            <form id="formDaftar">

                <!-- Nama -->
                <div class="row mb-3">
                    <div class="col">
                        <label class="form-label">Nama Depan</label>
                        <input type="text" class="form-control" name="depan" required>
                    </div>
                    <div class="col">
                        <label class="form-label">Nama Belakang</label>
                        <input type="text" class="form-control" name="belakang" required>
                    </div>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" name="user" required>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="text" class="form-control" name="password" id="password" minlength="6" required>
                    <small class="text-muted">Minimal 6 karakter</small>
                </div>

                <!-- Konfirmasi Password -->
                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-control" id="konfirmasi" required>
                </div>

                <!-- Nomor HP -->
                <div class="mb-3">
                    <label class="form-label">Nomor HP</label>
                    <input type="tel" class="form-control" name="nomor" pattern="[0-9]+" placeholder="08xxxxxxxxxx" required>
                </div>

                <!-- Sekolah -->
                <div class="mb-3">
                    <label class="form-label">Nama Panjang Sekolah</label>
                    <input type="text" class="form-control" name="panjang" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Pendek Sekolah</label>
                    <input type="text" class="form-control" name="pendek" required>
                </div>

                <!-- Lama Pendidikan -->
                <div class="mb-3">
                    <label class="form-label">Lama Pendidikan</label>
                    <select class="form-select" name="lama" required>
                        <option value="">-- Pilih --</option>
                        <option value="1">1 Tahun</option>
                        <option value="2">2 Tahun</option>
                        <option value="3">3 Tahun</option>
                        <option value="4">4 Tahun</option>
                        <option value="5">5 Tahun</option>
                        <option value="6">6 Tahun</option>
                    </select>
                    <small class="text-muted">Contoh: SD=6, SMP=3, SMK=3</small>
                </div>

                <a href="admin/index.php" class="btn btn-warning w-40">
                    Login
                </a>
                <button type="submit" class="btn btn-primary w-40">
                    Daftar
                </button>
            </form>

            <div id="result" class="mt-3"></div>

        </div>
    </div>
</div>

<script>
document.getElementById("formDaftar").addEventListener("submit", function(e){
    e.preventDefault();

    const password = document.getElementById("password").value;
    const konfirmasi = document.getElementById("konfirmasi").value;
    const result = document.getElementById("result");

    if(password !== konfirmasi){
        result.innerHTML = `<div class="alert alert-danger">
            Password dan konfirmasi tidak sama
        </div>`;
        return;
    }

    const data = new FormData(this);

    fetch("kirim.php", {
        method: "POST",
        body: data
    })
    .then(res => res.json())
    .then(res => {
        if(res.status === "success"){
            result.innerHTML = `<div class="alert alert-success">${res.message}</div>`;
            this.reset();
        } else {
            result.innerHTML = `<div class="alert alert-danger">${res.message}</div>`;
        }
    })
    .catch(() => {
        result.innerHTML = `<div class="alert alert-danger">Kesalahan server</div>`;
    });
});
</script>

</body>
</html>
