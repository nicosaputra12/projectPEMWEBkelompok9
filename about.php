<?php $judul = 'About Us'; include 'includes/header.php'; ?>

<h2 class="mb-4">Tim Pembuat</h2>
<div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
  <?php foreach ($anggota as $a) { ?>
    <div class="col">
      <div class="card text-center h-100">
        <img src="<?= $a['foto'] ?>" class="card-img-top" alt="Foto <?= $a['nama'] ?>"
             style="aspect-ratio: 1 / 1; object-fit: cover;">
        <div class="card-body p-2">
          <h6 class="mb-1"><?= $a['nama'] ?></h6>
          <small>NIM: <?= $a['nim'] ?></small>
        </div>
      </div>
    </div>
  <?php } ?>
</div>

<?php include 'includes/footer.php'; ?>