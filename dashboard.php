<?php include 'config/koneksi.php'; ?>
<?php include 'Layout/Navbar.php'; ?>

<h2>Dashboard</h2>

<?php
$p = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM peserta"))[0];
$w = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM workshop"))[0];
$t = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM peserta_workshop"))[0];
$pn = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM panitia"))[0];
?>

<ul>
    <li>Total Peserta: <?= $p ?></li>
    <li>Total Workshop: <?= $w ?></li>
    <li>Total Transaksi: <?= $t ?></li>
    <li>Total Panitia: <?= $pn ?></li>
</ul>