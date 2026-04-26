<?php include '../config/koneksi.php'; ?>
<?php include '../Layout/Navbar.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Peserta Workshop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-4">

<h3>Data Peserta Workshop</h3>

<a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Data</a>

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
    <th>No</th>
    <th>Peserta</th>
    <th>Workshop</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;

$query = mysqli_query($conn, "
SELECT 
    pw.id_peserta,
    pw.id_workshop,
    p.nama_peserta,
    w.judul_workshop
FROM peserta_workshop pw
JOIN peserta p ON pw.id_peserta = p.id_peserta
JOIN workshop w ON pw.id_workshop = w.id_workshop
");

while($d = mysqli_fetch_assoc($query)){
?>

<tr>
<td><?= $no++ ?></td>
<td><?= $d['nama_peserta'] ?></td>
<td><?= $d['judul_workshop'] ?></td>
<td>
    <a href="edit.php?idp=<?= $d['id_peserta'] ?>&idw=<?= $d['id_workshop'] ?>" 
       class="btn btn-warning btn-sm">Edit</a>

    <a href="hapus.php?idp=<?= $d['id_peserta'] ?>&idw=<?= $d['id_workshop'] ?>" 
       class="btn btn-danger btn-sm"
       onclick="return confirm('Yakin hapus?')">Hapus</a>
</td>
</tr>

<?php } ?>

</tbody>
</table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>