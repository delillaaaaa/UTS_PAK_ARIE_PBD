<?php include '../config/koneksi.php';

$idp = $_GET['idp'];
$idw = $_GET['idw'];

$data = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT * FROM peserta_workshop
WHERE id_peserta='$idp' AND id_workshop='$idw'
"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Peserta Workshop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-4">

<h3>Edit Peserta Workshop</h3>

<form method="POST">

<div class="mb-3">
<label>Peserta</label>
<select name="peserta" class="form-control">
<?php
$p = mysqli_query($conn, "SELECT * FROM peserta");
while($d = mysqli_fetch_assoc($p)){
$sel = ($d['id_peserta'] == $data['id_peserta']) ? "selected" : "";
echo "<option value='$d[id_peserta]' $sel>$d[nama_peserta]</option>";
}
?>
</select>
</div>

<div class="mb-3">
<label>Workshop</label>
<select name="workshop" class="form-control">
<?php
$w = mysqli_query($conn, "SELECT * FROM workshop");
while($d = mysqli_fetch_assoc($w)){
$sel = ($d['id_workshop'] == $data['id_workshop']) ? "selected" : "";
echo "<option value='$d[id_workshop]' $sel>$d[judul_workshop]</option>";
}
?>
</select>
</div>

<button name="update" class="btn btn-success">Update</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>

<?php
if(isset($_POST['update'])){
mysqli_query($conn, "
UPDATE peserta_workshop SET
id_peserta='$_POST[peserta]',
id_workshop='$_POST[workshop]'
WHERE id_peserta='$idp' AND id_workshop='$idw'
");
header("Location:index.php");
}
?>

</div>
</body>
</html>