<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mahasiswa oleh Ronaa Syarwah - 2310010159</title>
</head>

<body>
    <h1>Selamat Datang di web Ronaa Syarwah Metode Result</h1>
    <table border="2">
        <thead>
            <tr>
                <th>NO</th>
                <th>NIM</th>
                <th>Nama</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            foreach ($result as $row) {
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row->NIM; ?></td>
                <td><?= $row->nama_mhs; ?></td>
            </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</body>

</html>