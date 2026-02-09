<?php
session_start();
// ===============================
// AMBIL DATA DARI URL
// ===============================
$id = $_GET['bioskop'] ?? 0;

// ===============================
// DATA BIOSKOP
// ===============================
$bioskop = [
    ["Avengers", "avengers.jpg"],
    ["Spiderman", "spiderman.jpg"],
    ["Batman", "batman.webp"]
];

$stok = $_SESSION['stok'][$id];
// ===============================
// AMBIL DATA FORM
// ===============================
$judulFilm  = $bioskop[$id][0];
$gambarFilm = $bioskop[$id][1];


$admin = 2500;
$showPopup = false; //mematiakkan popup

// ===============================
// PROSES FORM
// ===============================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $jam     = $_POST['jam'] ?? '';
    $ruangan = $_POST['ruangan'] ?? 0;
    $jumlah  = $_POST['jumlah'] ?? 0;

    if ($ruangan == 150000) {
        $tipe_ruang = "VIP";
    } else {
        $tipe_ruang = "Reguler";
    }

    if ($judulFilm == "Batman" && $jumlah > 2) {
        $ruangan -= 10000;
    }

    $total = ($ruangan * $jumlah) + ($admin * $jumlah);

    // POPUP HANYA SAAT SIMPAN 
    if (isset($_POST['simpan'])) {
        $_SESSION['stok'][$id] -= $jumlah;
        $showPopup = true;
    }
}

?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Form Transaksi</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

    <body>
        <div class="container mt-5">
            <div class="card">
                <div class="card-header text-center">
                    <h5>Form Transaksi</h5>
                </div>
                    <div class="card-body">
                        
                        <form method="post">
                        <div class="text-center mb-4">
                            <img src="img/<?= $gambarFilm ?>" 
                                class="img-fluid rounded"
                                style="max-height:250px; object-fit:cover;">
                            <h4 class="fw-bold mt-3"><?= $judulFilm ?></h4>
                            <p class="text-danger fw-bold">Stok Tersisa: <?= $stok ?></p>
                        </div>

                        <label class="form-label">Nama Film</label>
                        

                            <input type="text" class="form-control" value="<?= $judulFilm ?>" readonly><br>
                    
                            <label class="form-label">Jam Tayang</label><br>
                            <input type="radio" name="jam" value="12:00"> 12:00
                            <input type="radio" name="jam" value="16:00" class="ms-3"> 16:00
                            <input type="radio" name="jam" value="18:00" class="ms-3"> 18:00 <br><br>

                            <label class="form-label">Jenis Ruangan</label><br>
                            <input type="radio" name="ruangan" value="150000"> VIP - Rp 150.000<br>
                            <input type="radio" name="ruangan" value="75000"> Reguler - Rp 75.000<br><br>

                            <label for="jumlah">Jumlah Tiket:</label>
                            <input type="number" class="form-control mb-3" name="jumlah" placeholder="Jumlah" value="<?= $jumlah ?>">

                            <button class="btn btn-primary mb-3" name="hitungtotal">Hitung</button><br>


                            <label for="hargatotal">Total (termasuk biaya admin):</label>
                            <input type="number" class="form-control mb-3" name="hargatotal" placeholder="Pembayaran" value="<?= $total ?>">

                            <button class="btn btn-success" name="simpan">Simpan</button>

                        </form>
                    </div>
                </div>
            </div>
            <?php if ($showPopup): ?>
            <script>
            alert(
                "Pesanan Berhasil\n\n" +
                "Nama Film : <?= $judulFilm ?>\n" +
                "Jam Tayang : <?= $jam ?>\n" +
                "Ruangan : <?= $tipe_ruang ?>\n" +
                "Jumlah Tiket : <?= $jumlah ?>\n" +
                "Biaya Admin : Rp <?= number_format($admin * $jumlah) ?>\n" +
                "Total Bayar : Rp <?= number_format($total) ?>"
            );
            window.location = "index.php";
            </script>
            <?php endif; ?>
    </body>
</html>


jika pengguna memasukkan promo batman maka setiap pembelian lebih dari 2 tiket mendapat diskon 10.000