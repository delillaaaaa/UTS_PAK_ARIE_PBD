<?php include '../config/koneksi.php';

$data = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM panitia WHERE id_panitia=$_GET[id]"
));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Panitia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-4">

<h3>Edit Panitia</h3>

<form method="POST">

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" class="form-control" value="<?= $data['nama_panitia'] ?>">
</div>

<div class="mb-3">
<label>Kontak</label>
<input type="text" name="kontak" class="form-control" value="<?= $data['kontak_panitia'] ?>">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" value="<?= $data['email_panitia'] ?>">
</div>

<button name="update" class="btn btn-success">Update</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>

<?php
if(isset($_POST['update'])){
mysqli_query($conn,"
UPDATE panitia SET
nama_panitia='$_POST[nama]',
kontak_panitia='$_POST[kontak]',
email_panitia='$_POST[email]'
WHERE id_panitia=$_GET[id]
");
header("Location:index.php");
}
?>

</div>
</body>
</html>