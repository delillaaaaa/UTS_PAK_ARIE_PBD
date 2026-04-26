<?php
include '../config/koneksi.php';

mysqli_query($conn,
"DELETE FROM panitia WHERE id_panitia=$_GET[id]"
);

header("Location:index.php");
?>