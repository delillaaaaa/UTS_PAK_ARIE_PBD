<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Sistem Workshop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body {
        margin: 0;
        font-family: Arial;
        background: 
        linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
        url('assets/img/workshop.jpg');
        background-size: cover;
        color: white;
    }

    .card-custom {
        background: rgba(255,255,255,0.9);
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        text-align: center;
        transition: 0.3s;
    }

    .card-custom:hover {
        transform: translateY(-5px);
    }

    .card-custom h2 {
        margin: 0;
        color: black;
    }

    .card-custom p {
        color: gray;
    }
    </style>
</head>

<body>

<?php include 'Layout/Navbar.php'; ?>

<div class="container mt-4">

<?php
$peserta = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM peserta"));
$workshop = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM workshop"));
$transaksi = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM peserta_workshop"));
$panitia = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM panitia"));
?>

<h3>Dashboard</h3>

<div class="row">
    <div class="col-md-3">
        <div class="card-custom">
            <h2><?= $peserta['total'] ?></h2>
            <p>Total Peserta</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-custom">
            <h2><?= $workshop['total'] ?></h2>
            <p>Total Workshop</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-custom">
            <h2><?= $transaksi['total'] ?></h2>
            <p>Total Pendaftaran</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-custom">
            <h2><?= $panitia['total'] ?></h2>
            <p>Total Panitia</p>
        </div>
    </div>
</div>

<h3 class="mt-5">Menu</h3>

<div class="row">
    <div class="col-md-3">
        <a href="peserta/index.php" class="btn btn-primary w-100 mb-2">Data Peserta</a>
    </div>

    <div class="col-md-3">
        <a href="workshop/index.php" class="btn btn-success w-100 mb-2">Data Workshop</a>
    </div>

    <div class="col-md-3">
        <a href="panitia/index.php" class="btn btn-warning w-100 mb-2">Data Panitia</a>
    </div>

    <div class="col-md-3">
        <a href="peserta_workshop/index.php" class="btn btn-danger w-100 mb-2">Pendaftaran Workshop</a>
    </div>
</div>

</div>

<!-- Bootstrap JS (biar navbar toggle jalan) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>