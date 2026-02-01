<?php include 'koneksi.php'; 
if(isset($_POST['simpan'])){
    $nama = $_POST['nama_barang'];
    $kat  = $_POST['kategori'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    $insert = mysqli_query($koneksi, "INSERT INTO barang (nama_barang, kategori, stok, harga) VALUES ('$nama', '$kat', '$stok', '$harga')");
    if($insert) header("location:index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Tambah Barang Baru</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Kursi Kantor" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <input type="text" name="kategori" class="form-control" placeholder="Mebel, Elektronik, dll">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stok</label>
                                <input type="number" name="stok" class="form-control" value="0">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Harga (Rp)</label>
                                <input type="number" name="harga" class="form-control" placeholder="0">
                            </div>
                        </div>
                        <div class="mt-3">
                            <button type="submit" name="simpan" class="btn btn-primary w-100">Simpan Data</button>
                            <a href="index.php" class="btn btn-secondary w-100 mt-2">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>