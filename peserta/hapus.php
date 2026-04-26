<?php
include '../config/koneksi.php';

mysqli_query($conn,
"DELETE FROM peserta WHERE id_peserta=$_GET[id]"
);

header("Location:index.php");
?>