<?php include '../config/koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Panitia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-4">

<h3>Tambah Panitia</h3>

<form method="POST">

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-3">
<label>Kontak</label>
<input type="text" name="kontak" class="form-control" required>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<button name="simpan" class="btn btn-success">Simpan</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>

<?php
if(isset($_POST['simpan'])){
mysqli_query($conn,"
INSERT INTO panitia (nama_panitia, kontak_panitia, email_panitia)
VALUES ('$_POST[nama]', '$_POST[kontak]', '$_POST[email]')
");
header("Location:index.php");
}
?>

</div>
</body>
</html>