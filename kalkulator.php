<?php
$judul = 'Kalkulator';
include 'includes/header.php';
$total = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jumlah = (int) $_POST['jumlah'];
    if ($jumlah > 0) {
        $item = $produk[(int) $_POST['produk']];
        $total = $item['harga'] * $jumlah;
        if ($jumlah >= 5) { $total = $total * 0.9; } // diskon 10%
    }
}
?>
<h2>Kalkulator Pesanan</h2>
<form method="post" class="mb-3">
  <select name="produk" class="form-select mb-2">
    <?php foreach ($produk as $i => $p) { ?>
      <option value="<?= $i ?>"><?= $p['nama'] ?> - Rp <?= number_format($p['harga'], 0, ',', '.') ?></option>
    <?php } ?>
  </select>
  <input type="number" name="jumlah" class="form-control mb-2" placeholder="Jumlah (beli 5 atau lebih diskon 10%)">
  <button class="btn btn-dark">Hitung</button>
</form>

<?php if ($total !== null) { ?>
  <div class="alert alert-success">Total bayar: <b>Rp <?= number_format($total, 0, ',', '.') ?></b></div>
<?php } ?>

<?php include 'includes/footer.php'; ?>
