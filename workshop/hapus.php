<?php
include '../config/koneksi.php';

mysqli_query($conn,
"DELETE FROM workshop WHERE id_workshop=$_GET[id]"
);

header("Location:index.php");
?>