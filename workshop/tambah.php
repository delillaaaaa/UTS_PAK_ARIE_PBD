<?php include '../config/koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Workshop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-4">

<h3>Tambah Workshop</h3>

<form method="POST">

<div class="mb-3">
<label>Judul Workshop</label>
<input type="text" name="judul" class="form-control" required>
</div>

<div class="mb-3">
<label>Tanggal</label>
<input type="date" name="tanggal" class="form-control" required>
</div>

<div class="mb-3">
<label>Tempat</label>
<input type="text" name="tempat" class="form-control" required>
</div>

<button name="simpan" class="btn btn-success">Simpan</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>

<?php
if(isset($_POST['simpan'])){
mysqli_query($conn,"
INSERT INTO workshop (judul_workshop, tanggal_workshop, tempat_workshop)
VALUES ('$_POST[judul]', '$_POST[tanggal]', '$_POST[tempat]')
");
header("Location:index.php");
}
?>

</div>
</body>
</html>