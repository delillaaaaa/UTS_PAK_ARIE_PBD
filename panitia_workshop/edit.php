<?php include '../config/koneksi.php';

$idp=$_GET['idp'];
$idw=$_GET['idw'];

$data=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM panitia_workshop
WHERE id_panitia='$idp' AND id_workshop='$idw'
"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Panitia Workshop</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-4">

<h3>Edit Panitia Workshop</h3>

<form method="POST">

<div class="mb-3">
<label>Panitia</label>
<select name="panitia" class="form-control">
<?php
$p=mysqli_query($conn,"SELECT * FROM panitia");
while($d=mysqli_fetch_assoc($p)){
$sel=($d['id_panitia']==$data['id_panitia'])?'selected':'';
echo "<option value='$d[id_panitia]' $sel>$d[nama_panitia]</option>";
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
$sel=($d['id_workshop']==$data['id_workshop'])?'selected':'';
echo "<option value='$d[id_workshop]' $sel>$d[judul_workshop]</option>";
}
?>
</select>
</div>

<div class="mb-3">
<label>Jabatan</label>
<input type="text" name="jabatan" class="form-control" value="<?= $data['jabatan'] ?>">
</div>

<button name="update" class="btn btn-success">Update</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>

<?php
if(isset($_POST['update'])){
mysqli_query($conn,"
UPDATE panitia_workshop SET
id_panitia='$_POST[panitia]',
id_workshop='$_POST[workshop]',
jabatan='$_POST[jabatan]'
WHERE id_panitia='$idp' AND id_workshop='$idw'
");
header("Location:index.php");
}
?>

</div>
</body>
</html>