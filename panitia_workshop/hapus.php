<?php
include '../config/koneksi.php';

mysqli_query($conn,"
DELETE FROM panitia_workshop
WHERE id_panitia=$_GET[idp]
AND id_workshop=$_GET[idw]
");

header("Location:index.php");
?>