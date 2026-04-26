<?php include '../config/koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Peserta Workshop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-4">

<h3>Tambah Peserta Workshop</h3>

<form method="POST">

<div class="mb-3">
<label>Peserta</label>
<select name="peserta" class="form-control" required>
<?php
$p = mysqli_query($conn, "SELECT * FROM peserta");
while($d = mysqli_fetch_assoc($p)){
echo "<option value='$d[id_peserta]'>$d[nama_peserta]</option>";
}
?>
</select>
</div>

<div class="mb-3">
<label>Workshop</label>
<select name="workshop" class="form-control" required>
<?php
$w = mysqli_query($conn, "SELECT * FROM workshop");
while($d = mysqli_fetch_assoc($w)){
echo "<option value='$d[id_workshop]'>$d[judul_workshop]</option>";
}
?>
</select>
</div>

<button name="simpan" class="btn btn-success">Simpan</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>

<?php
if(isset($_POST['simpan'])){
mysqli_query($conn, "
INSERT INTO peserta_workshop (id_peserta, id_workshop)
VALUES ('$_POST[peserta]', '$_POST[workshop]')
");
header("Location:index.php");
}
?>

</div>
</body>
</html>