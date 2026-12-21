<?php
$judul = 'Katalog';
$pilih = $_GET['kategori'] ?? 'Semua';
include 'includes/header.php';
$kategori = ['Semua', 'Kopi', 'Non-Kopi', 'Makanan'];
?>

<h2>Katalog Menu</h2>
<div class="mb-3">
  <?php foreach ($kategori as $k) { ?>
    <a href="?kategori=<?= $k ?>" class="btn btn-sm <?= $pilih == $k ? 'btn-dark' : 'btn-outline-dark' ?>"><?= $k ?></a>
  <?php } ?>
</div>

<div class="row">
  <?php foreach ($produk as $p) {
      if ($pilih == 'Semua' || $pilih == $p['kategori']) { ?>
    <div class="col-12 col-md-4 mb-3">
      <div class="card"><div class="card-body">
        <h5><?= $p['nama'] ?></h5>
        <span class="badge bg-secondary"><?= $p['kategori'] ?></span>
        <p class="mt-2 mb-0">Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
      </div></div>
    </div>
  <?php } } ?>
</div>

<?php include 'includes/footer.php'; ?>
