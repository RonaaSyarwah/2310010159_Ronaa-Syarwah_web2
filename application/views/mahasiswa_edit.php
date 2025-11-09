<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa oleh Ronaa Syarwah - 2310010159</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bs-primary-rgb: 186, 104, 200; /* Lilac color */
        }
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background-color: #ba68c8 !important; /* Lilac */
        }
        .btn-primary {
            background-color: #ba68c8;
            border-color: #ba68c8;
        }
        .btn-primary:hover {
            background-color: #9c27b0;
            border-color: #9c27b0;
        }
        .card {
            border: none;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Web Ronaa Syarwah</a>
            <div class="navbar-nav">
                <a class="nav-link" href="<?php echo site_url('mahasiswa') ?>">Mahasiswa</a>
                <a class="nav-link" href="<?php echo site_url('prodi') ?>">Program Studi</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h1 class="card-title mb-0">Form Edit Mahasiswa</h1>
            </div>
            <div class="card-body">
                <form action="<?php echo site_url('mahasiswa/perbaharui/'.$mahasiswa->id_mahasiswa) ?>" method="post">
                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" class="form-control" name="nim" value="<?php echo $mahasiswa->NIM ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="nama_mhs" class="form-label">Nama Mahasiswa</label>
                        <input type="text" class="form-control" name="nama_mhs" value="<?php echo $mahasiswa->nama_mhs ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="id_prodi" class="form-label">Program Studi</label>
                        <select class="form-select" name="id_prodi" id="id_prodi">
                        <option value="" selected disabled>Pilih Program Studi</option>
                        <?php foreach ($prodi as $ps) : ?>
                        <option value="<?= $ps->id_prodi; ?>"><?= $ps->nama_prodi; ?></option>
                        <?php endforeach; ?>
                       </select><br>
             
                    <button type="submit" class="btn btn-primary">Perbaharui</button>
                    <a href="<?php echo site_url('mahasiswa') ?>" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
