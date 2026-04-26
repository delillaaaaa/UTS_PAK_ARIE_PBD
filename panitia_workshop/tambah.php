<?php include '../config/koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Panitia Workshop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-4">

<h3>Tambah Panitia Workshop</h3>

<form method="POST">

<div class="mb-3">
<label>Panitia</label>
<select name="panitia" class="form-control">
<?php
$p=mysqli_query($conn,"SELECT * FROM panitia");
while($d=mysqli_fetch_assoc($p)){
echo "<option value='$d[id_panitia]'>$d[nama_panitia]</option>";
}
?>
</select>
</div>

<div class="mb-3">
<label>Workshop</label>
<select name="workshop" class="form-control">
<?php
$w=mysqli_query($conn,"SELECT * FROM workshop");
while($d=mysqli_fetch_assoc($w)){
echo "<option value='$d[id_workshop]'>$d[judul_workshop]</option>";
}
?>
</select>
</div>

<div class="mb-3">
<label>Jabatan</label>
<input type="text" name="jabatan" class="form-control">
</div>

<button name="simpan" class="btn btn-success">Simpan</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>

<?php
if(isset($_POST['simpan'])){
mysqli_query($conn,"
INSERT INTO panitia_workshop (id_panitia,id_workshop,jabatan)
VALUES ('$_POST[panitia]','$_POST[workshop]','$_POST[jabatan]')
");
header("Location:index.php");
}
?>

</div>
</body>
</html>