<?php
include 'koneksi.php';

// Menangkap nama file ini secara dinamis agar redirect tidak salah alamat
$nama_file_ini = basename(__FILE__);

// ==========================================
// PROSES TAMBAH DATA
// ==========================================
if (isset($_POST['tambah'])) {
    // Menggunakan real_escape_string agar aman dari error tanda petik (')
    $nama_alat = mysqli_real_escape_string($conn, $_POST['nama_alat']);
    $jumlah    = (int)$_POST['jumlah']; // Memastikan input wajib angka

    // Kita masukkan ke kolom nama_alat dan jumlah
    $query_tambah = "INSERT INTO alat (nama_alat, jumlah) VALUES ('$nama_alat', '$jumlah')";
    
    if (mysqli_query($conn, $query_tambah)) {
        header("Location: " . $nama_file_ini);
        exit(); 
    } else {
        die("Gagal menambah data: " . mysqli_error($conn));
    }
}

// ==========================================
// PROSES HAPUS DATA
// ==========================================
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus']; // Memastikan ID berupa angka agar aman

    $query_hapus = "DELETE FROM alat WHERE id = $id";

    if (mysqli_query($conn, $query_hapus)) {
        header("Location: " . $nama_file_ini);
        exit();
    } else {
        die("Gagal menghapus data: " . mysqli_error($conn));
    }
}

// ==========================================
// PROSES TAMPIL DATA
// ==========================================
$query = mysqli_query($conn, "SELECT * FROM alat ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Alat</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f4f6f9;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .form-control {
            border-radius: 12px;
            height: 50px;
        }
        .btn-custom {
            border-radius: 12px;
            height: 50px;
        }
        .table thead {
            background: #212529;
            color: white;
        }
        .badge-jumlah {
            font-size: 14px;
            padding: 8px 14px;
            border-radius: 10px;
        }
        .judul {
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <div class="card p-4">

        <h2 class="judul mb-4">
            <i class="bi bi-box-seam"></i>
            Data Alat
        </h2>

        <form method="POST">
            <div class="row">
                <div class="col-md-5 mb-3">
                    <input type="text" name="nama_alat" class="form-control" placeholder="Nama alat" required>
                </div>

                <div class="col-md-5 mb-3">
                    <input type="number" name="jumlah" class="form-control" placeholder="Jumlah" min="0" required>
                </div>

                <div class="col-md-2 mb-3">
                    <button type="submit" name="tambah" class="btn btn-success w-100 btn-custom">
                        <i class="bi bi-plus-circle"></i> Tambah
                    </button>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Nama Alat</th>
                        <th width="150">Jumlah</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                <?php
                $no = 1;
                if ($query && mysqli_num_rows($query) > 0) {
                    while($data = mysqli_fetch_assoc($query)) :
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>
                            <b><?= htmlspecialchars($data['nama_alat']); ?></b>
                        </td>
                        <td>
                            <span class="badge bg-primary badge-jumlah">
                                <?php 
                                    // Solusi jitu: Cek apakah key 'jumlah' ada, jika tidak ada (null), 
                                    // dia akan otomatis mencari key alternatif seperti 'stok' atau 'qty'.
                                    echo $data['jumlah'] ?? $data['Jumlah'] ?? $data['stok'] ?? $data['qty'] ?? '0'; 
                                ?>
                            </span>
                        </td>
                        <td>
                            <a href="?hapus=<?= $data['id']; ?>" 
                               onclick="return confirm('Yakin hapus data?')" 
                               class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                <?php 
                    endwhile; 
                } else { 
                ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted">Belum ada data di database.</td>
                    </tr>
                <?php } ?>

                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>