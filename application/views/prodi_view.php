<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Program Studi oleh Ronaa Syarwah - 2310010159</title>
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
        .table {
            background-color: white;
        }
        .card {
            border: none;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .table thead th {
            background-color: #ba68c8;
            color: white;
        }
        .table tbody tr:nth-child(even) {
            background-color: #f3e5f5; /* Light lilac for even rows */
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
                <h1 class="card-title mb-0">Data Program Studi</h1>
            </div>
            <div class="card-body">
                <a href="<?php echo site_url('prodi/tambah') ?>" class="btn btn-primary mb-3">Tambah Program Studi</a>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>Kode Prodi</th>
                                <th>Nama Program Studi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($prodi as $row) {
                            ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $row->kode_prodi; ?></td>
                                    <td><?= $row->nama_prodi; ?></td>
                                    <td>
                                        <a href="<?php echo site_url('prodi/edit/' . $row->id_prodi) ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="<?php echo site_url('prodi/hapus/' . $row->id_prodi) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
