<?php
include '../config/koneksi.php';

mysqli_query($conn, "
DELETE FROM peserta_workshop
WHERE id_peserta=$_GET[idp]
AND id_workshop=$_GET[idw]
");

header("Location:index.php");
?>