<?php include '../config/koneksi.php';

$data = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM workshop WHERE id_workshop=$_GET[id]"
));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Workshop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-4">

<h3>Edit Workshop</h3>

<form method="POST">

<div class="mb-3">
<label>Judul Workshop</label>
<input type="text" name="judul" class="form-control" value="<?= $data['judul_workshop'] ?>">
</div>

<div class="mb-3">
<label>Tanggal</label>
<input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal_workshop'] ?>">
</div>

<div class="mb-3">
<label>Tempat</label>
<input type="text" name="tempat" class="form-control" value="<?= $data['tempat_workshop'] ?>">
</div>

<button name="update" class="btn btn-success">Update</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>

<?php
if(isset($_POST['update'])){
mysqli_query($conn,"
UPDATE workshop SET
judul_workshop='$_POST[judul]',
tanggal_workshop='$_POST[tanggal]',
tempat_workshop='$_POST[tempat]'
WHERE id_workshop=$_GET[id]
");
header("Location:index.php");
}
?>

</div>
</body>
</html>