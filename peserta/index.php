<?php include '../config/koneksi.php'; ?>
<?php include '../Layout/Navbar.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Peserta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-4">

<h3>Data Peserta</h3>

<a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Data</a>

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Kontak</th>
    <th>Email</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;
$q = mysqli_query($conn, "SELECT * FROM peserta");

while($d = mysqli_fetch_assoc($q)){
?>

<tr>
<td><?= $no++ ?></td>
<td><?= $d['nama_peserta'] ?></td>
<td><?= $d['kontak_peserta'] ?></td>
<td><?= $d['email_peserta'] ?></td>
<td>
    <a href="edit.php?id=<?= $d['id_peserta'] ?>" class="btn btn-warning btn-sm">Edit</a>
    <a href="hapus.php?id=<?= $d['id_peserta'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
</td>
</tr>

<?php } ?>

</tbody>
</table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>