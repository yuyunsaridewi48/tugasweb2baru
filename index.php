<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembelian Kain</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Form Pemesanan Baju Jahit</h2>

<?php
$pesan = "";
$tipe  = "";

if (isset($_POST['beli'])) {

    // Ambil data
    $nama    = htmlspecialchars($_POST['nama']);
    $panjang = (float) $_POST['panjang'];
    $jenis   = $_POST['jenis'] ?? '';
    $lengan  = $_POST['lengan'] ?? '';
    $warna   = htmlspecialchars($_POST['warna']);
    $catatan = htmlspecialchars($_POST['catatan']);

    // Tentukan harga per meter & diskon
    if ($jenis == "Katun") {
        $harga_per_meter = 50000;
        $diskon_persen = 0.05;
    } elseif ($jenis == "Satin") {
        $harga_per_meter = 75000;
        $diskon_persen = 0.10;
    } elseif ($jenis == "Sutra") {
        $harga_per_meter = 100000;
        $diskon_persen = 0.15;
    } else {
        $harga_per_meter = 0;
        $diskon_persen = 0;
    }

    // Validasi
    if ($nama == "" || $panjang <= 0 || $jenis == "" || $lengan == "" || $warna == "") {
        $pesan = "Semua data wajib diisi dengan benar!";
        $tipe  = "error";
    } else {

        // 1️⃣ Total kain (sebelum diskon)
        $total_kain = $panjang * $harga_per_meter;

        // 2️⃣ Diskon dari total kain
        $potongan_diskon = $total_kain * $diskon_persen;

        // 3️⃣ Total bayar (setelah diskon)
        $total_bayar = $total_kain - $potongan_diskon;

        $pesan = "Pembelian berhasil diproses";
        $tipe  = "success";
    }
}
?>

<?php if ($pesan != ""): ?>
<div class="pesan <?= $tipe; ?>">
    <?= $pesan; ?>
</div>
<?php endif; ?>

<form method="post">
    <label>Nama Barang</label>
    <input type="text" name="nama" required>

    <label>Panjang Kain (meter)</label>
    <input type="number" name="panjang" step="0.1" min="0.1" required>

    <label>Jenis Bahan</label>
    <div class="radio-group">
        <label><input type="radio" name="jenis" value="Katun"> Katun</label>
        <label><input type="radio" name="jenis" value="Satin"> Satin</label>
        <label><input type="radio" name="jenis" value="Sutra"> Sutra</label>
    </div>

    <label>Pilihan Lengan</label>
    <div class="radio-group">
        <label><input type="radio" name="lengan" value="Pendek"> Lengan Pendek</label>
        <label><input type="radio" name="lengan" value="Panjang"> Lengan Panjang</label>
    </div>

    <label>Warna</label>
    <input type="text" name="warna" required>

    <label>Catatan Khusus</label>
    <textarea name="catatan"></textarea>

    <button type="submit" name="beli">Beli</button>
    <button type="reset" class="reset">Reset</button>
</form>

<?php if (isset($total_bayar) && $tipe == "success"): ?>
<div class="hasil">
    <h3>Detail Pembelian</h3>
    Nama Barang : <?= $nama; ?><br>
    Panjang Kain : <?= $panjang; ?> meter<br>
    Jenis Bahan : <?= $jenis; ?><br>
    Harga per Meter : Rp <?= number_format($harga_per_meter,0,',','.'); ?><br>
    Pilihan Lengan : <?= $lengan; ?><br>
    Warna : <?= $warna; ?><br>
    Catatan : <?= $catatan ?: "-"; ?><br><br>

    <strong>Total Kain (Sebelum Diskon)</strong><br>
    Rp <?= number_format($total_kain,0,',','.'); ?><br><br>

    Diskon : <?= $diskon_persen * 100; ?>%<br>
    Potongan Diskon : Rp <?= number_format($potongan_diskon,0,',','.'); ?><br><br>

    <strong>Total Bayar</strong><br>
    Rp <?= number_format($total_bayar,0,',','.'); ?>
</div>
<?php endif; ?>

</div>
</body>
</html>