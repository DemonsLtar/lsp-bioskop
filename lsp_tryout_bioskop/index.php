<?php 
session_start();
$bioskop = [
    ["Avengers", "avengers.jpg"],
    ["Spiderman", "spiderman.jpg"],
    ["Batman", "batman.webp"]
];

if (!isset($_SESSION['stok'])) {
    $_SESSION['stok'] = [10, 10, 10];
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tiket Bioskop</title>

    <style>
        .carousel-item img {
            height: 450px;
            object-fit: cover;
        }
        .produk-card img{
            width:100%;
            height:200px;
            object-fit:cover;
            border-radius:20px;
        }
    </style>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Tiket Bioskop</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Transaksi</a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- CAROUSEL -->
<div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="img/hitam.webp" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>Selamat Datang di Tiket Bioskop</h5>
        <p>Dapatkan pengalaman menonton film terbaik bersama kami!</p>
        <a href="#produk" class="btn btn-primary">Lihat Film</a>
      </div>
    </div>
  </div>
</div>

<!-- PRODUK -->
<section id="produk">
    <div class="container mt-5">
        <h2 class="text-center fw-bold mb-4">Daftar Film</h2>
        <div class="row">

            <?php foreach ($bioskop as $tiket => $tampil) { ?>
            <div class="col-md-4 mb-4">
                <div class="produk-card border p-3">
                    <img src="img/<?=$tampil[1]?>" alt="<?=$tampil[0]?>">
                    <p>Stok: <b><?= $_SESSION['stok'][$tiket] ?></b></p>
                    <h5 class="mt-3 fw-bold"><?=$tampil[0]?></h5>
                    <a href="pesan.php?bioskop=<?= $tiket ?>" 
   class="btn btn-primary btn-sm mt-2 w-100
   <?= $_SESSION['stok'][$tiket] == 0 ? 'disabled' : '' ?>">
   Pesan Tiket
</a>
                </div>
            </div>
            <?php } ?>

        </div>
    </div>
</section>

<section id="footer" class="bg-body-tertiary mt-5">
    <div class="container text-center py-3">
        <p class="mb-0">&copy; 2024 Tiket Bioskop. All rights reserved.</p>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>