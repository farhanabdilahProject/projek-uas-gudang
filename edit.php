<?php 
include 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM barang WHERE id='$id'");
$data = mysqli_fetch_array($query);

// Jika tombol update ditekan
if(isset($_POST['update'])){
    $nama = $_POST['nama_barang'];
    $kat  = $_POST['kategori'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];

    $update = mysqli_query($koneksi, "UPDATE barang SET nama_barang='$nama', kategori='$kat', stok='$stok', harga='$harga' WHERE id='$id'");
    
    if($update) {
        header("location:index.php");
    } else {
        echo "Gagal mengupdate data.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang | Gudang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Edit Data Barang</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control" value="<?php echo $data['nama_barang']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <input type="text" name="kategori" class="form-control" value="<?php echo $data['kategori']; ?>">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stok</label>
                                <input type="number" name="stok" class="form-control" value="<?php echo $data['stok']; ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Harga (Rp)</label>
                                <input type="number" name="harga" class="form-control" value="<?php echo $data['harga']; ?>">
                            </div>
                        </div>
                        <div class="mt-3">
                            <button type="submit" name="update" class="btn btn-warning w-100 fw-bold">Update Data</button>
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