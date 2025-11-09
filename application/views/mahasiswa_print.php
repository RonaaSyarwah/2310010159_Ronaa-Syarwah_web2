<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Daftar Mahasiswa Oleh Ronaa Syarwah - 2310010159</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #ba68c8;
            color: white;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
        }
        @media print {
            body {
                margin: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>DATA MAHASISWA</h1>
        <p>Universitas Apa yaa</p>
        <p>Jl. mana saja yuk No. 08, Yunani</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama Mahasiswa</th>
                <th>Program Studi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            foreach ($mahasiswa as $row) {
            ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $row->NIM; ?></td>
                    <td><?php echo $row->nama_mhs; ?></td>
                    <td><?php echo $row->nama_prodi; ?></td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Yunani, <?php echo date('d F Y'); ?></p>
        <br><br><br>
        <p>(Ronaa Syarwah)</p>
        <p>NIM: 2310010159</p>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
